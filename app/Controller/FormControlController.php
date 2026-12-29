<?php
class FormControlController extends AppController {
	var $name = 'FormControl';
	var $cache_dir = 'img/cache';
	var $cache_width = 400;
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter('admin_index');

	}

	public function admin_index() {
		$this->layout = 'admin_default_layout';

	}

	public function admin_index_pagination() {
		$this->layout = 'admin_default_layout';

	}

	public function admin_index_pagination_filter() {
		$this->layout = 'admin_default_layout';

	}

	public function admin_paginationdata() {
		$this->autorender = 'ajax';

		$this->State = ClassRegistry::init('State');

		$records_count = $this->State->find('count', array());

		$limit = (intval($this->request->query['limit']) != 0) ? $this->request->query['limit'] : 10;
		$offset = (intval($this->request->query['offset']) != 0) ? $this->request->query['offset'] : 0;

		$page_no = $offset / $limit;

		if ($page_no == 0) {
			$page_no = 1;
		}
		$totalavailablerecord = $page_no * $limit;

		if ($totalavailablerecord <= ($records_count + $limit)) {

			$this->paginate = array(
				'page' => $page_no,
				'limit' => $limit,
			);
			$this->set('data', $this->paginate('State'));

		} else {
			echo "";
			die;
		}

	}

	public function admin_index_pagination_filter1() {

		$this->autorender = 'ajax';

		$this->State = ClassRegistry::init('State');
		$condition = array();

		if (isset($this->request->query['a']) && !empty($this->request->query['a'])) {
			$condition = array('State.name LIKE' => '%' . $this->request->query['a'] . '%');
		} else {
			$condition = array();
		}

		$records_count = $this->State->find('count', array(
			'conditions' => $condition,
		));

		$limit = (intval($this->request->query['limit']) != 0) ? $this->request->query['limit'] : 10;
		$offset = (intval($this->request->query['offset']) != 0) ? $this->request->query['offset'] : 0;

		$page_no = $offset / $limit;

		if ($page_no == 0) {
			$page_no = 1;
		}
		$totalavailablerecord = $page_no * $limit;

		if ($totalavailablerecord <= ($records_count + $limit)) {

			$this->paginate = array(
				'page' => $page_no,
				'limit' => $limit,
				'conditions' => $condition,
				'order' => 'State.name ASC',
			);
			$this->set('data', $this->paginate('State'));

		} else {
			echo "";
			die;
		}

	}

}

?>