<?php
class ProductImageController extends AppController {
	var $name = 'ProductImage';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();

		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';

		$this->Auth->allow('sub_ProductImage','ProductImage_detail');

		if (isset($this->Security) && ($this->RequestHandler->isAjax() || $this->RequestHandler->isPost())) {
			$this->Security->validatePost = false;
			$this->Security->enabled = false;
			$this->Security->csrfCheck = false;
		}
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
			$this->ProductImage->recursive = 0;

			$iDisplayStart = intval($this->request->data['start']);
			$iDisplayLength = intval($this->request->data['length']);

			if(isset($this->request->data['ProductImage']['product_id']) && !empty($this->request->data['ProductImage']['product_id'])){
				$condition[] = array('Product.product_name LIKE' => '%' . $this->request->data['ProductImage']['product_id'] . '%');
			}

			if (isset($this->request->data['ProductImage']['status']) && $this->request->data['ProductImage']['status'] != '') {
				$condition[] = array('ProductImage.status' => $this->request->data['ProductImage']['status']);
			}

			$iTotalRecords = $this->ProductImage->find('count', array(
				'conditions' => $condition,
			));

			$page_no = 0;
			$sort_column = $this->request->data['order'][0]['column'];
			$sort_order = $this->request->data['order'][0]['dir'];

			$sort_column_array = array(
				1 => "ProductImage.id",
				2 => "Product.product_name",
				3 => "ProductImage.sort_order",
				4 => "ProductImage.status",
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
				'contain' => array('Product'),
				'fields' => array('Product.product_name','ProductImage.sort_order', 'ProductImage.status', 'ProductImage.id'),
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
			$data = $this->paginate('ProductImage');
			
			if($page_no==0 || $page_no==1)
			{
			$page_no=0;
			$s_n=$page_no*$iDisplayLength;
			}else{
			$s_n=($page_no-1)*$iDisplayLength;	
			}
			foreach ($data as $key => $result) {
				$id = ($key + 1)+$s_n; 

				if ($result['ProductImage']['status'] == 1) {
					$staus_value_active = $result['ProductImage']['status'];
					$staus_label_active = "Active";

					$staus_value = 0;
					$staus_label = "Inactive";
				} else {
					$staus_value_active = $result['ProductImage']['status'];
					$staus_label_active = "Inactive";

					$staus_value = 1;
					$staus_label = "Active";

				}

				$records["data"][] = array(
					'<input type="checkbox" name="data[data_id][]" value="' . $result['ProductImage']['id'] . '"class="checkboxes"/>',
					$id,
					$result['Product']['product_name'],
					$result['ProductImage']['sort_order'],
					'<select class="form-control" id="changestatus" data-model="ProductImage" data-id="' . $result['ProductImage']['id'] . '">
                    <option value="' . $staus_value_active . '">' . $staus_label_active . '</option>
                     <option value="' . $staus_value . '">' . $staus_label . '</option>
                    </select>',
					'<a href="' . ADMIN_URL . 'ProductImage/edit/' . $result['ProductImage']['id'] . '" class="btn default btn-xs green-stripe"><i class="fa fa-edit"></i> Edit </a></a>',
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
		if ($this->request->is('post')) 
		{
           
			$this->ProductImage->create();
			if ($this->ProductImage->save($this->request->data)) 
			{
 
				$this->Session->setFlash('Product Image Added Successfully!', 'message_good');
				$this->redirect(array('controller' => 'ProductImage', 'action' => 'index'));
			} else {
				$this->Session->setFlash('Product Image Not Added Please Try Again!', 'message_bad');
			}
		}
		
		$product = $this->ProductImage->Product->find('list',array(
		            'contain' => array(),
		            'conditions' => array('Product.status' => 1),
		            'fields' => array('id','product_name'),
		));
		$this->set('product',$product);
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
					$ProductImageData = $this->ProductImage->find('first', array(
						'contain' => array(),
						'conditions' => array('ProductImage.id' => $Id),
					));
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

		if (empty($Session_data)) 
		{
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}
		$this->ProductImage->id = $id;
		if (empty($id)) 
		{
			$this->Session->setFlash('Invalid Product Image!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('put') || $this->request->is('post')) 
		{
			/*if(!isset($this->request->data['ProductImage']['show_home_page_pro']))
			{
				$this->request->data['ProductImage']['show_home_page_pro'] = 0;
			}*/
			
			if ($this->ProductImage->save($this->request->data)) 
			{
				$this->Session->setFlash('Product Image Updated Successfully!', 'message_good');
				$this->redirect(array('controller' => 'ProductImage', 'action' => 'index'));
			} else {
				$this->Session->setFlash('Product Image Not Updated Please Try Again!', 'message_bad');
			}
		}
		$result = $this->ProductImage->find('first', array(
			'contain' => array('Product'),
			'conditions' => array('ProductImage.id' => $id),
		));
		
		if (count($result) == 0) {
			$this->Session->setFlash('Invalid Product Image Detail!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}
		$this->request->data = $result;

		if (isset($this->request->data['ProductImage']['image']) && is_file(DIR_IMAGE . $this->request->data['ProductImage']['image'])) {
			$this->request->data['ProductImage']['thumb1'] = $this->General->CropImage($this->request->data['ProductImage']['image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result['ProductImage']['image'])) {
			$this->request->data['ProductImage']['thumb1'] = $this->General->CropImage($result['ProductImage']['image'], 100, 100);
		} else {
			$this->request->data['ProductImage']['thumb1'] = $this->General->CropImage('no_image.png', 100, 100);
		}

		$product = $this->ProductImage->Product->find('list',array(
		            'contain' => array(),
		            'conditions' => array('Product.status' => 1),
		            'fields' => array('id','product_name'),
		));
		$this->set('product',$product);

	}
}