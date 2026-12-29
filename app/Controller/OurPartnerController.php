<?php
class OurPartnerController extends AppController {
	var $name = 'OurPartner';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();

		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';

		$this->Auth->allow();

		if (isset($this->Security) && ($this->RequestHandler->isAjax() || $this->RequestHandler->isPost())) {
			$this->Security->validatePost = false;
			$this->Security->enabled = false;
			$this->Security->csrfCheck = false;
		}
	}

	public function index()
	{
		$this->layout = "front_child_layout";
		
		$ourpartner = $this->OurPartner->find('all',array(
				'contain' => array(),
				'conditions' => array('OurPartner.status' => 1),
				'order' => 'OurPartner.sort_order ASC',
		));
		$this->set('our_artner',$ourpartner);
	}
	
	public function admin_index() 
	{
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		$this->layout = 'admin_default_layout';
		$condition = array();
		if ($this->request->is('ajax')) {
			$this->layout = 'ajax';
			$this->autoRender = false;
			$this->OurPartner->recursive = 0;

			$iDisplayStart = intval($this->request->data['start']);
			$iDisplayLength = intval($this->request->data['length']);

			if (isset($this->request->data['OurPartner']['title']) && !empty($this->request->data['OurPartner']['title'])) {
				$condition[] = array('OurPartner.title LIKE ' => '%' . $this->request->data['OurPartner']['title'] . '%');
			}

			if (isset($this->request->data['OurPartner']['status']) && $this->request->data['OurPartner']['status'] != '') {
				$condition[] = array('OurPartner.status' => $this->request->data['OurPartner']['status']);
			}

			$iTotalRecords = $this->OurPartner->find('count', array(
				'conditions' => $condition,
			));

			$page_no = 0;
			$sort_column = $this->request->data['order'][0]['column'];
			$sort_order = $this->request->data['order'][0]['dir'];

			$sort_column_array = array(
				1 => "OurPartner.id",
				2 => "OurPartner.title",
				3 => "OurPartner.image",
				4 => "OurPartner.sort_order",
				5 => "OurPartner.status",
			);
			$sort_order_array = array(
				'asc' => " ASC",
				'desc' => " DESC",
			);
			$sort_order_condition = $sort_column_array[$sort_column] . $sort_order_array[$sort_order];

			if ($iDisplayStart != 0) {
				$page_no = ($iDisplayStart / $iDisplayLength) + 1;
			}

			$this->paginate = array(
				'contain' => array(),
				'fields' => array('OurPartner.title','OurPartner.image','OurPartner.sort_order', 'OurPartner.status', 'OurPartner.id'),
				'conditions' => $condition,
				'page' => $page_no,
				'maxLimit' => $iTotalRecords,
				'limit' => $iDisplayLength,
				'order' => $sort_order_condition,
			);

			$iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength;
			$sEcho = intval($_REQUEST['draw']);

			$records = array();
			$records["data"] = array();

			$end = $iDisplayStart + $iDisplayLength;
			$end = $end > $iTotalRecords ? $iTotalRecords : $end;
			$data = $this->paginate('OurPartner');

			if($page_no==0 || $page_no==1)
			{
			$page_no=0;
			$s_n=$page_no*$iDisplayLength;
			}else{
			$s_n=($page_no-1)*$iDisplayLength;	
			}
			foreach ($data as $key => $result) {
				$id = ($key + 1)+$s_n; 

				if ($result['OurPartner']['status'] == 1) {
					$staus_value_active = $result['OurPartner']['status'];
					$staus_label_active = "Active";

					$staus_value = 0;
					$staus_label = "Inactive";
				} else {
					$staus_value_active = $result['OurPartner']['status'];
					$staus_label_active = "Inactive";

					$staus_value = 1;
					$staus_label = "Active";

				}
                
                if(isset($result['OurPartner']['image']) && !empty($result['OurPartner']['image'])) {

					$image = '<img src="'.SITE_URL.'files/'.$result['OurPartner']['image'].'" width="100">';
				} else {

					$image = '<img src="'.USER_IMAGE.'" width="100">';
				}
				
				$records["data"][] = array(
					'<input type="checkbox" name="data[data_id][]" value="' . $result['OurPartner']['id'] . '"class="checkboxes"/>',
					$id,
					$result['OurPartner']['title'],
					$image,
					$result['OurPartner']['sort_order'],
					'<select class="form-control" id="changestatus" data-model="OurPartner" data-id="' . $result['OurPartner']['id'] . '">
                    <option value="' . $staus_value_active . '">' . $staus_label_active . '</option>
                     <option value="' . $staus_value . '">' . $staus_label . '</option>
                    </select>',
					'<a href="' . ADMIN_URL . 'OurPartner/edit/' . $result['OurPartner']['id'] . '" class="btn default btn-xs green-stripe"><i class="fa fa-edit"></i> Edit </a></a>',
				);
			}

			if (isset($_REQUEST["customActionType"]) && $_REQUEST["customActionType"] == "group_action") {
				$records["customActionStatus"] = "OK"; // pass custom message(useful for getting status of group actions)
				$records["customActionMessage"] = "Group action successfully has been completed. Well done!"; // pass custom message(useful for getting status of group actions)
			}

			$records["draw"] = $sEcho;
			$records["recordsTotal"] = $iTotalRecords;
			$records["recordsFiltered"] = $iTotalRecords;

			echo json_encode($records);

		}
	}

	public function admin_add() 
	{
		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}
		if ($this->request->is('post')) {

			$this->OurPartner->create();
			if ($this->OurPartner->save($this->request->data)) {

				$OurPartnerId = $this->OurPartner->getLastInsertId();

				$this->Session->setFlash('Our Partner Added Successfully!', 'message_good');
				$this->redirect(array('controller' => 'OurPartner', 'action' => 'index'));
			} else {
				$this->Session->setFlash('Our Partner Not Added Please Try Again!', 'message_bad');
			}

		}
	}

	public function admin_multiple_delete() 
	{
		$this->layout = 'admin_default_layout';
		$this->autoRender = false;
		$Session_data = $this->Session->read('Auth.Admin');
		if (empty($Session_data)) {
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}
		if ($this->request->is('post')) {
			$model = $this->request->data['model'];
			if (!empty($model)) {
				$this->model = ClassRegistry::init($model);
				foreach ($this->request->data['data_id'] as $Id) {
					$this->model->delete($Id, false);
				}
				$this->Session->setFlash('Records are successfully deleted', 'message_good');
				$this->redirect($this->referer());
			} else {
				$this->Session->setFlash('Invalid ' . $model, 'message_bad');
				$this->redirect($this->referer());
			}
		}
	}

	public function admin_edit($id = null) 
	{
		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');
		$result = array();
		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		$this->OurPartner->id = $id;
		if (empty($id)) {
			$this->Session->setFlash('Invalid OurPartner!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('put') || $this->request->is('post')) 
		{
			if ($this->OurPartner->save($this->request->data)) {
				$this->Session->setFlash('Our Partner Updated Successfully!', 'message_good');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash('Our Partner Not Updated Please Try Again!', 'message_bad');
			}

		} else {
			$result = $this->OurPartner->find('first', array(
				'contain' => array(),
				'conditions' => array('OurPartner.id' => $id),
			));

			if (count($result) == 0) {
				$this->Session->setFlash('Invalid Our Partner!', 'message_bad');
				$this->redirect(array('action' => 'index'));
			}
			$this->request->data = $result;

			if (isset($this->request->data['OurPartner']['image']) && is_file(DIR_IMAGE . $this->request->data['OurPartner']['image'])) {
				$this->request->data['OurPartner']['thumb1'] = $this->General->CropImage($this->request->data['OurPartner']['image'], 100, 100);
			} elseif (is_file(DIR_IMAGE . $result['OurPartner']['image'])) {
				$this->request->data['OurPartner']['thumb1'] = $this->General->CropImage($result['OurPartner']['image'], 100, 100);
			} else {
				$this->request->data['OurPartner']['thumb1'] = $this->General->CropImage('no_image.png', 100, 100);
			}
		}
	}

}