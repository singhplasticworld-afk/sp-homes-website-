<?php
class InformationPageController extends AppController {
	var $name = 'InformationPage';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();
		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';
		$this->Auth->allow('App_GetInformationPageContent', 'page');

		if (isset($this->Security) && ($this->RequestHandler->isAjax() || $this->RequestHandler->isPost())) {
			$this->Security->validatePost = false;
			$this->Security->enabled = false;
			$this->Security->csrfCheck = false;
		}
	}

	public function admin_index() {

		$this->layout = 'admin_default_layout';
		$condition = array();

		if ($this->request->is('ajax')) {
			$this->layout = 'ajax';
			$this->autoRender = false;

			$iDisplayStart = intval($this->request->data['start']);
			$iDisplayLength = intval($this->request->data['length']);

			if (isset($this->request->data['InformationPage']['title']) && !empty($this->request->data['InformationPage']['title'])) {
				$condition[] = array('InformationPage.title LIKE ' => '%' . $this->request->data['InformationPage']['title'] . '%');
			}

			if (isset($this->request->data['InformationPage']['seo_keyword']) && !empty($this->request->data['InformationPage']['seo_keyword'])) {
				$condition[] = array('InformationPage.seo_keyword LIKE ' => '%' . $this->request->data['InformationPage']['seo_keyword'] . '%');
			}

			if (isset($this->request->data['InformationPage']['status']) && $this->request->data['InformationPage']['status'] != '') {
				$condition[] = array('InformationPage.status' => $this->request->data['InformationPage']['status']);
			}

			$condition[] = array();

			$iTotalRecords = $this->InformationPage->find('count', array(
				'conditions' => $condition,
			));

			$page_no = 0;
			$sort_column = $this->request->data['order'][0]['column'];
			$sort_order = $this->request->data['order'][0]['dir'];

			$sort_column_array = array(
				1 => "InformationPage.id",
				2 => "InformationPage.title",
				3 => "InformationPage.seo_keyword",
				4 => "InformationPage.sort_order",
				5 => "InformationPage.status",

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
				'fields' => array('id', 'title', 'seo_keyword', 'sort_order', 'status'),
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
			$data = $this->paginate('InformationPage');
			if($page_no==0 || $page_no==1)
			{
			$page_no=0;
			$s_n=$page_no*$iDisplayLength;
			}else{
			$s_n=($page_no-1)*$iDisplayLength;	
			}
			foreach ($data as $key => $result) {
				$id = ($key + 1)+$s_n; 
				if ($result['InformationPage']['status'] == 1) {
					$staus_value_active = $result['InformationPage']['status'];
					$staus_label_active = "Active";

					$staus_value = 0;
					$staus_label = "Inactive";
				} else {
					$staus_value_active = $result['InformationPage']['status'];
					$staus_label_active = "Inactive";

					$staus_value = 1;
					$staus_label = "Active";

				}

				$records["data"][] = array(
					'<input type="checkbox" name="data[data_id][]" value="' . $result['InformationPage']['id'] . '"class="checkboxes"/>',
					$id,
					$result['InformationPage']['title'],
					$result['InformationPage']['seo_keyword'],
					$result['InformationPage']['sort_order'],
					'<select class="form-control" id="changestatus" data-model="InformationPage" data-id="' . $result['InformationPage']['id'] . '">
                    <option value="' . $staus_value_active . '">' . $staus_label_active . '</option>
                     <option value="' . $staus_value . '">' . $staus_label . '</option>
                    </select>',

					'<a href="' . ADMIN_URL . 'InformationPage/edit/' . $result['InformationPage']['id'] . '" class="btn default btn-xs green-stripe"><i class="fa fa-edit"></i>Edit</a> ',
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

			$this->InformationPage->set($this->request->data);

			$this->InformationPage->create();

			if ($this->InformationPage->save($this->request->data)) {
				$this->Session->setFlash('Information Page Added Successfully!', 'message_good');
				$this->redirect(array('controller' => 'InformationPage', 'action' => 'index'));
			}

		}
	}

	public function admin_multiple_delete() {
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

	public function admin_edit($id = null) {
		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		$this->InformationPage->id = $id;
		if (empty($id)) {
			$this->Session->setFlash('Invalid Information Page!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('put') || $this->request->is('post')) {

			if ($this->InformationPage->save($this->request->data)) {
				$this->Session->setFlash('Information Page Updated Successfully!', 'message_good');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash('Information Page Not Updated Please Try Again!', 'message_bad');
			}

		} else {
			$result = $this->InformationPage->find('first', array(
				'contain' => array(),
				'conditions' => array('InformationPage.id' => $id),
			));

			if (count($result) == 0) {
				$this->Session->setFlash('Invalid Information Page!', 'message_bad');
				$this->redirect(array('action' => 'index'));
			}
			$this->request->data = $result;

		}
	}

	/*public function App_GetInformationPageContent() {
		$this->layout = 'ajax';
		$this->autoRender = false;
		$message = '';
		$result_array = array();
		$status = false;

		$PageID = $this->request->data['id'];

		if (isset($PageID) && !empty($PageID)) {
			$result = $this->InformationPage->find('first', array(
				'contain' => array(),
				'conditions' => array('InformationPage.id' => $PageID, 'InformationPage.status' => 1),
			));

			$result = Set::extract('/InformationPage/.', $result);

			if (isset($result) && !empty($result)) {
				$result = array(
					'title' => $result[0]['title'],
					'description' => $result[0]['description'],
				);

				$message = 'Page Content Available';
				$status = true;

				$result_array = array(
					'status' => $status,
					'message' => $message,
					'data' => $result,
				);
			} else {
				$message = 'No Data Found!';
				$status = true;

				$result_array = array(
					'status' => $status,
					'message' => $message,
				);
			}
		} else {
			$message = 'Oops Something Wrong!';
			$status = true;

			$result_array = array(
				'status' => $status,
				'message' => $message,
			);
		}
		echo json_encode($result_array);die;

	}*/

	public function page() {
		$this->layout = 'front_child_layout';
		$slug = $this->params->pass[0];
		$page = array();
		if (!empty($slug)) {
			$info_page = $this->InformationPage->find('first', array(
				'contain' => array(),
				'fields' => array('id', 'title', 'description', 'meta_description', 'meta_keyword', 'seo_keyword','meta_title','sort_order'),
				'conditions' => array('InformationPage.seo_keyword' => $slug),
				'order',
			));
   
			if (!empty($info_page)) {

				$meta_title = $info_page['InformationPage']['meta_title'];
				$this->set(compact('meta_title'));

				$meta_keywords = $info_page['InformationPage']['meta_keyword'];
				$this->set(compact('meta_keywords'));

				$meta_desc = $info_page['InformationPage']['meta_description'];
				$this->set(compact('meta_desc'));

			} else {
				$this->Session->setFlash('Invalid Category', 'message_bad');
				$this->redirect(array('controller' => 'Home', 'action' => 'index'));

			}
			 //pr($info_page); die;
			$this->set('result', $info_page);
			// pr($info_page); die;
			$this->set('information_page_id', $info_page['InformationPage']['id']);
		}
	}

}