<?php
class ProductController extends AppController {
	var $name = 'Product';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();

		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';

		$this->Auth->allow('sub_product','product_detail');

		if (isset($this->Security) && ($this->RequestHandler->isAjax() || $this->RequestHandler->isPost())) {
			$this->Security->validatePost = false;
			$this->Security->enabled = false;
			$this->Security->csrfCheck = false;
		}
	}
	
	public function index()
	{
		$this->layout = "front_child_layout";

		$this->set('meta_title',$this->General->GetConfigValue('config_product_meta_title'));
	    $this->set('meta_keyword',$this->General->GetConfigValue('config_product_meta_keyword'));
	    $this->set('meta_description',$this->General->GetConfigValue('config_product_meta_description'));

        $product = $this->Product->find('all',array(
				'contain' => array(),
				'conditions' => array('Product.status' => 1),
				'order' => 'Product.sort_order ASC',
				'limit' => 3,
		));
		$this->set('product',$product);
	}

	public function product_detail($seo_keyword)
	{
		$this->layout = "front_child_layout";
		$productDetail = $this->Product->find('first',array(
				'contain' => array('ProductImage' => array(
				            'conditions' => array('status' => 1),
				            'order' => 'ProductImage.sort_order ASC',
				),'ProductDetail' => array('detail_sort_order ASC')),
				'conditions' => array('Product.status' => 1,'Product.seo_url' => $seo_keyword),
		));
		$this->set('meta_title',$productDetail['Product']['meta_title']);
		$this->set('meta_description',$productDetail['Product']['meta_description']);
		$this->set('meta_keyword',$productDetail['Product']['meta_keyword']);
		$this->set('productDetail',$productDetail);
		
		$all_product = $this->Product->find('all',array(
		              'contain' => array(),
		              'conditions' => array('Product.status' => 1,'Product.id !=' => $productDetail['Product']['id']),
		              'order' => 'Product.sort_order ASC',
		));
		$this->set('all_product',$all_product);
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
			$this->Product->recursive = 0;

			$iDisplayStart = intval($this->request->data['start']);
			$iDisplayLength = intval($this->request->data['length']);

			if(isset($this->request->data['Product']['product_name']) && !empty($this->request->data['Product']['product_name'])){
				$condition[] = array('Product.product_name LIKE' => '%' . $this->request->data['Product']['product_name'] . '%');
			}

			if (isset($this->request->data['Product']['status']) && $this->request->data['Product']['status'] != '') {
				$condition[] = array('Product.status' => $this->request->data['Product']['status']);
			}

			$iTotalRecords = $this->Product->find('count', array(
				'conditions' => $condition,
			));

			$page_no = 0;
			$sort_column = $this->request->data['order'][0]['column'];
			$sort_order = $this->request->data['order'][0]['dir'];

			$sort_column_array = array(
				1 => "Product.id",
				2 => "Product.product_name",
				3 => "Product.sort_order",
				4 => "Product.status",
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
				'fields' => array('Product.product_name','Product.sort_order', 'Product.status', 'Product.id'),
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
			$data = $this->paginate('Product');
			
			if($page_no==0 || $page_no==1)
			{
			$page_no=0;
			$s_n=$page_no*$iDisplayLength;
			}else{
			$s_n=($page_no-1)*$iDisplayLength;	
			}
			foreach ($data as $key => $result) {
				$id = ($key + 1)+$s_n; 

				if ($result['Product']['status'] == 1) {
					$staus_value_active = $result['Product']['status'];
					$staus_label_active = "Active";

					$staus_value = 0;
					$staus_label = "Inactive";
				} else {
					$staus_value_active = $result['Product']['status'];
					$staus_label_active = "Inactive";

					$staus_value = 1;
					$staus_label = "Active";

				}

				$records["data"][] = array(
					'<input type="checkbox" name="data[data_id][]" value="' . $result['Product']['id'] . '"class="checkboxes"/>',
					$id,
					$result['Product']['product_name'],
					$result['Product']['sort_order'],
					'<select class="form-control" id="changestatus" data-model="Product" data-id="' . $result['Product']['id'] . '">
                    <option value="' . $staus_value_active . '">' . $staus_label_active . '</option>
                     <option value="' . $staus_value . '">' . $staus_label . '</option>
                    </select>',
					'<a href="' . ADMIN_URL . 'Product/edit/' . $result['Product']['id'] . '" class="btn default btn-xs green-stripe"><i class="fa fa-edit"></i> Edit </a></a>',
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
           
			$this->Product->create();
			if ($this->Product->save($this->request->data)) 
			{
			    $productId = $this->Course->getLastInsertId(); 
                $code=array();
				if (isset($this->request->data['Product']['ProductDetail'])) 
				{
					$code = $this->request->data['Product']['ProductDetail']['code'];
					$name = $this->request->data['Product']['ProductDetail']['name'];
					$size = $this->request->data['Product']['ProductDetail']['size'];
					$mrp = $this->request->data['Product']['ProductDetail']['mrp'];
					//$color_code = $this->request->data['Product']['ProductDetail']['color_code'];
					$detail_sort_order = $this->request->data['Product']['ProductDetail']['detail_sort_order'];
					for ($i = 0; $i < count($code); $i++) 
					{
						$this->Product->ProductDetail->create();
						$this->Product->ProductDetail->save(array('product_detail_id' => $productId, 'code' => $code[$i], 'name' => $name[$i], 'size' => $size[$i], 'mrp' => $mrp[$i],'detail_sort_order' => $detail_sort_order[$i]));
					}
				}
				
				$this->Session->setFlash('Product Added Successfully!', 'message_good');
				$this->redirect(array('controller' => 'Product', 'action' => 'index'));
			} else {
				$this->Session->setFlash('Product Not Added Please Try Again!', 'message_bad');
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
					$ProductData = $this->Product->find('first', array(
						'contain' => array(),
						'conditions' => array('Product.id' => $Id),
					));
					$this->model->delete($Id, false);
					$product_detail = array(
						'ProductDetail.product_detail_id' => $Id,
					);
					$this->Product->ProductDetail->deleteAll($product_detail, false);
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
		$this->Product->id = $id;
		if (empty($id)) 
		{
			$this->Session->setFlash('Invalid Product!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('put') || $this->request->is('post')) 
		{
			if(!isset($this->request->data['Product']['show_home_page_pro']))
			{
				$this->request->data['Product']['show_home_page_pro'] = 0;
			}
			
			/*if(!isset($this->request->data['Product']['display_popular_product']))
			{
				$this->request->data['Product']['display_popular_product'] = 0;
			}*/
			
			if ($this->Product->save($this->request->data)) 
			{
                $ProductId = $id;
                
                $code=array();
                $this->Product->ProductDetail->deleteAll(array('ProductDetail.product_detail_id' => $ProductId), false);
				if (isset($this->request->data['Product']['ProductDetail']['code']) && !empty($this->request->data['Product']['ProductDetail']['code'])) {

					$code = $this->request->data['Product']['ProductDetail']['code'];
					$name = $this->request->data['Product']['ProductDetail']['name'];
					$size = $this->request->data['Product']['ProductDetail']['size'];
					$mrp = $this->request->data['Product']['ProductDetail']['mrp'];
					//$color_code = $this->request->data['Product']['ProductDetail']['color_code'];
					$detail_sort_order = $this->request->data['Product']['ProductDetail']['detail_sort_order'];	

					for ($i = 0; $i < count($code); $i++) 
					{
						$this->Product->ProductDetail->create();
						$this->Product->ProductDetail->save(array('product_detail_id' => $ProductId, 'code' => $code[$i], 'name' => $name[$i],'size' => $size[$i],'mrp' => $mrp[$i],'detail_sort_order' => $detail_sort_order[$i]));
					}
				}
				
				$this->Session->setFlash('Product Detail Updated Successfully!', 'message_good');
				$this->redirect(array('controller' => 'Product', 'action' => 'index'));
			} else {
				$this->Session->setFlash('Product Detail Not Updated Please Try Again!', 'message_bad');
			}
		}
		$result = $this->Product->find('first', array(
			'contain' => array('ProductDetail'),
			'conditions' => array('Product.id' => $id),
		));
		
		if (count($result) == 0) {
			$this->Session->setFlash('Invalid Product Detail!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}
		$this->request->data = $result;

		if (isset($this->request->data['Product']['banner_image']) && is_file(DIR_IMAGE . $this->request->data['Product']['banner_image'])) {
			$this->request->data['Product']['thumb55'] = $this->General->CropImage($this->request->data['Product']['banner_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result['Product']['banner_image'])) {
			$this->request->data['Product']['thumb55'] = $this->General->CropImage($result['Product']['banner_image'], 100, 100);
		} else {
			$this->request->data['Product']['thumb55'] = $this->General->CropImage('no_image.png', 100, 100);
		}

		if (isset($this->request->data['Product']['product_image']) && is_file(DIR_IMAGE . $this->request->data['Product']['product_image'])) {
			$this->request->data['Product']['thumb66'] = $this->General->CropImage($this->request->data['Product']['product_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result['Product']['product_image'])) {
			$this->request->data['Product']['thumb66'] = $this->General->CropImage($result['Product']['product_image'], 100, 100);
		} else {
			$this->request->data['Product']['thumb66'] = $this->General->CropImage('no_image.png', 100, 100);
		}

	}
}