<?php
class AboutDataController extends AppController {
	var $name = 'AboutData';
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

	public function admin_index() {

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
			$this->AboutData->recursive = 0;

			$iDisplayStart = intval($this->request->data['start']);
			$iDisplayLength = intval($this->request->data['length']);

			if (isset($this->request->data['AboutData']['title']) && !empty($this->request->data['AboutData']['title'])) {
				$condition[] = array('AboutData.title LIKE ' => '%' . $this->request->data['AboutData']['title'] . '%');
			}

			if (isset($this->request->data['AboutData']['status']) && $this->request->data['AboutData']['status'] != '') {
				$condition[] = array('AboutData.status' => $this->request->data['AboutData']['status']);
			}

			$iTotalRecords = $this->AboutData->find('count', array(
				'conditions' => $condition,
			));

			$page_no = 0;
			$sort_column = $this->request->data['order'][0]['column'];
			$sort_order = $this->request->data['order'][0]['dir'];

			$sort_column_array = array(
				1 => "AboutData.id",
				2 => "AboutData.title",
				3 => "AboutData.sort_order",
				4 => "AboutData.status",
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
				'fields' => array('AboutData.title','AboutData.sort_order', 'AboutData.status', 'AboutData.id'),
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
			$data = $this->paginate('AboutData');

			if($page_no==0 || $page_no==1)
			{
			$page_no=0;
			$s_n=$page_no*$iDisplayLength;
			}else{
			$s_n=($page_no-1)*$iDisplayLength;	
			}
			foreach ($data as $key => $result) {
				$id = ($key + 1)+$s_n; 

				if ($result['AboutData']['status'] == 1) {
					$staus_value_active = $result['AboutData']['status'];
					$staus_label_active = "Active";

					$staus_value = 0;
					$staus_label = "Inactive";
				} else {
					$staus_value_active = $result['AboutData']['status'];
					$staus_label_active = "Inactive";

					$staus_value = 1;
					$staus_label = "Active";

				}

				/*if(isset($result['AboutData']['image']) && !empty($result['AboutData']['image'])) {

					$image = '<img src="'.SITE_URL.'files/'.$result['AboutData']['image'].'" width="100">';
				} else {

					$image = '<img src="'.USER_IMAGE.'" width="100">';
				}*/

				$records["data"][] = array(
					'<input type="checkbox" name="data[data_id][]" value="' . $result['AboutData']['id'] . '"class="checkboxes"/>',
					$id,
					$result['AboutData']['title'],
					$result['AboutData']['sort_order'],
					'<select class="form-control" id="changestatus" data-model="AboutData" data-id="' . $result['AboutData']['id'] . '">
                    <option value="' . $staus_value_active . '">' . $staus_label_active . '</option>
                     <option value="' . $staus_value . '">' . $staus_label . '</option>
                    </select>',
					'<a href="' . ADMIN_URL . 'AboutData/edit/' . $result['AboutData']['id'] . '" class="btn default btn-xs green-stripe"><i class="fa fa-edit"></i> Edit </a></a>',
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

	public function admin_add() {
		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}
		if ($this->request->is('post')) {

			$this->AboutData->create();
			if ($this->AboutData->save($this->request->data)) {

				$AboutDataId = $this->AboutData->getLastInsertId();

				$this->Session->setFlash('About Data Added Successfully!', 'message_good');
				$this->redirect(array('controller' => 'AboutData', 'action' => 'index'));
			} else {
				$this->Session->setFlash('About Data Not Added Please Try Again!', 'message_bad');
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

		$this->AboutData->id = $id;
		if (empty($id)) {
			$this->Session->setFlash('Invalid About Data!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('put') || $this->request->is('post')) {

			if ($this->AboutData->save($this->request->data)) {
				$this->Session->setFlash('About Data Updated Successfully!', 'message_good');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash('About Data Not Updated Please Try Again!', 'message_bad');
			}

		} else {
			$result = $this->AboutData->find('first', array(
				'contain' => array(),
				'conditions' => array('AboutData.id' => $id),
			));

			if (count($result) == 0) {
				$this->Session->setFlash('Invalid About Data!', 'message_bad');
				$this->redirect(array('action' => 'index'));
			}
			$this->request->data = $result;

			if (isset($this->request->data['AboutData']['image']) && is_file(DIR_IMAGE . $this->request->data['AboutData']['image'])) {
				$this->request->data['AboutData']['thumb1'] = $this->General->CropImage($this->request->data['AboutData']['image'], 100, 100);
			} elseif (is_file(DIR_IMAGE . $result['AboutData']['image'])) {
				$this->request->data['AboutData']['thumb1'] = $this->General->CropImage($result['AboutData']['image'], 100, 100);
			} else {
				$this->request->data['AboutData']['thumb1'] = $this->General->CropImage('no_image.png', 100, 100);
			}
		}
	}
}