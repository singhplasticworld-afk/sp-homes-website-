<?php
class BlogController extends AppController {
	var $name = 'Blog';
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

		$this->set('meta_title',$this->General->GetConfigValue('config_blog_meta_title'));
		$this->set('meta_keyword',$this->General->GetConfigValue('config_blog_meta_keyword'));
		$this->set('meta_description',$this->General->GetConfigValue('config_blog_meta_description'));

		$popular_blog = $this->Blog->find('all',array(
				'contain' => array(),
				'conditions' => array('Blog.status' => 1,'Blog.display_home' => 1),
				'order' => 'Blog.sort_order ASC',
		));
		$this->set('popular_blog',$popular_blog);
		
		$recent_blog = $this->Blog->find('all',array(
				'contain' => array(),
				'conditions' => array('Blog.status' => 1),
				'order' => 'Blog.sort_order DESC',
				'limit' => 2,
		));
		$this->set('recent_blog',$recent_blog);
		
		$all_blog = $this->Blog->find('all',array(
				'contain' => array(),
				'conditions' => array('Blog.status' => 1,'Blog.display_home' => 0),
				'order' => 'Blog.sort_order ASC',
		));
		$this->set('all_blog',$all_blog);
	}

	public function blog_detail($seo)
	{
		$this->layout = "front_child_layout";

		if(isset($seo) && !empty($seo)) 
		{
			$blog_detail = $this->Blog->find('first',array(
					'contain' => array(),
					'conditions' => array('Blog.status' => 1,'Blog.seo_keyword' => $seo),
			));
            $this->set('blog_detail',$blog_detail);
			$this->set('meta_title',$blog_detail['Blog']['meta_title']);
			$this->set('meta_keyword',$blog_detail['Blog']['meta_keyword']);
			$this->set('meta_description',$blog_detail['Blog']['meta_description']);
			

			$recent_blog = $this->Blog->find('all',array(
					'contain' => array(),
					'conditions' => array('Blog.status' => 1),
					'order' => 'Blog.id DESC',
					'limit' => 2,
			));
			$this->set('recent_blog',$recent_blog);
			
			$allBlog = $this->Blog->find('all',array(
					'contain' => array(),
					'conditions' => array('Blog.status' => 1,'Blog.id !=' => $blog_detail['Blog']['id']),
					'order' => 'Blog.id ASC',
					'limit' => 4,
			));
			$this->set('allBlog',$allBlog);

			/* Next Previous Link Code */
			/*$BlogLink = $this->Blog->find('neighbors',array(
						'field' => 'seo_keyword',
						'value' => $seo,
						'contain' => array(),
						'conditions' => array('Blog.status' => 1),
			));
			$this->set('BlogLink',$BlogLink);*/
			/* Next Previous Link Code */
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
			$this->Blog->recursive = 0;

			$iDisplayStart = intval($this->request->data['start']);
			$iDisplayLength = intval($this->request->data['length']);

			if (isset($this->request->data['Blog']['title']) && !empty($this->request->data['Blog']['title'])) {
				$condition[] = array('Blog.title LIKE ' => '%' . $this->request->data['Blog']['title'] . '%');
			}

			if (isset($this->request->data['Blog']['status']) && $this->request->data['Blog']['status'] != '') {
				$condition[] = array('Blog.status' => $this->request->data['Blog']['status']);
			}

			$iTotalRecords = $this->Blog->find('count', array(
				'conditions' => $condition,
			));

			$page_no = 0;
			$sort_column = $this->request->data['order'][0]['column'];
			$sort_order = $this->request->data['order'][0]['dir'];

			$sort_column_array = array(
				1 => "Blog.id",
				2 => "Blog.title",
				3 => "Blog.sort_order",
				4 => "Blog.status",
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
				'fields' => array('Blog.title','Blog.sort_order', 'Blog.status', 'Blog.id'),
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
			$data = $this->paginate('Blog');

			if($page_no==0 || $page_no==1)
			{
			$page_no=0;
			$s_n=$page_no*$iDisplayLength;
			}else{
			$s_n=($page_no-1)*$iDisplayLength;	
			}
			foreach ($data as $key => $result) {
				$id = ($key + 1)+$s_n; 

				if ($result['Blog']['status'] == 1) {
					$staus_value_active = $result['Blog']['status'];
					$staus_label_active = "Active";

					$staus_value = 0;
					$staus_label = "Inactive";
				} else {
					$staus_value_active = $result['Blog']['status'];
					$staus_label_active = "Inactive";

					$staus_value = 1;
					$staus_label = "Active";

				}

				$records["data"][] = array(
					'<input type="checkbox" name="data[data_id][]" value="' . $result['Blog']['id'] . '"class="checkboxes"/>',
					$id,
					$result['Blog']['title'],
					$result['Blog']['sort_order'],
					'<select class="form-control" id="changestatus" data-model="Blog" data-id="' . $result['Blog']['id'] . '">
                    <option value="' . $staus_value_active . '">' . $staus_label_active . '</option>
                     <option value="' . $staus_value . '">' . $staus_label . '</option>
                    </select>',
					'<a href="' . ADMIN_URL . 'Blog/edit/' . $result['Blog']['id'] . '" class="btn default btn-xs green-stripe"><i class="fa fa-edit"></i> Edit </a></a>',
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

			$this->Blog->create();
			if ($this->Blog->save($this->request->data)) {

				$BlogId = $this->Blog->getLastInsertId();

				$this->Session->setFlash('Blog Added Successfully!', 'message_good');
				$this->redirect(array('controller' => 'Blog', 'action' => 'index'));
			} else {
				$this->Session->setFlash('Blog Not Added Please Try Again!', 'message_bad');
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

		$this->Blog->id = $id;
		if (empty($id)) {
			$this->Session->setFlash('Invalid Blog!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('put') || $this->request->is('post')) 
		{
		    $this->request->data['Blog']['blog_date'] = date('Y-m-d' ,strtotime($this->request->data['Blog']['blog_date']));

			if(!isset($this->request->data['Blog']['display_home'])){

				$this->request->data['Blog']['display_home'] = 0;
			}

			if ($this->Blog->save($this->request->data)) {
				$this->Session->setFlash('Blog Updated Successfully!', 'message_good');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash('Blog Not Updated Please Try Again!', 'message_bad');
			}

		} else {
			$result = $this->Blog->find('first', array(
				'contain' => array(),
				'conditions' => array('Blog.id' => $id),
			));

			if (count($result) == 0) {
				$this->Session->setFlash('Invalid Blog!', 'message_bad');
				$this->redirect(array('action' => 'index'));
			}
			$this->request->data = $result;

			if (isset($this->request->data['Blog']['blog_image']) && is_file(DIR_IMAGE . $this->request->data['Blog']['blog_image'])) {
				$this->request->data['Blog']['thumb1'] = $this->General->CropImage($this->request->data['Blog']['blog_image'], 100, 100);
			} elseif (is_file(DIR_IMAGE . $result['Blog']['blog_image'])) {
				$this->request->data['Blog']['thumb1'] = $this->General->CropImage($result['Blog']['blog_image'], 100, 100);
			} else {
				$this->request->data['Blog']['thumb1'] = $this->General->CropImage('no_image.png', 100, 100);
			}
		}
	}

}