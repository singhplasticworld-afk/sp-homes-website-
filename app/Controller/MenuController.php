<?php
class MenuController extends AppController {
	var $name = 'Menu';
	public $msgs = array();

	public function admin_index() {

		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		if ($this->request->is('post')) {
			// pr($this->request->data); die;
			$this->Menu->set($this->request->data);
			if ($this->Menu->Validation()) {
				$this->Menu->create();
				if ($this->Menu->save($this->request->data)) {
					$this->Session->setFlash('Menu Added Successfully!', 'message_good');
					$this->redirect(array('controller' => 'Menu', 'action' => 'index'));
				}
			} else {
				$this->Session->setFlash('Menu Not Added Please Try Again!', 'message_bad');
			}
		}
		$this->Menu->recursive = 0;
		$result = $this->Menu->find('all', array(
			//'fields' => array('InformationPage.id', 'InformationPage.title', 'InformationPage.seo_keyword', 'InformationPage.sort_order', 'InformationPage.status'),
			'conditions' => '',
			'order' => 'Menu.positions ASC',
		));

		$this->InformationPage = ClassRegistry::init('InformationPage');
		$content_list = $this->InformationPage->find('list', array(
			'fields' => array('id', 'title'),
			'conditions' => array('status' => 1),
		));


		$this->set('Content_Link', $content_list);

		$this->set('results', $result);
	}

	public function admin_edit($id = null) {

		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		$this->Menu->id = $id;
		if (empty($id)) {
			$this->Session->setFlash('Invalid Menu!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('put') || $this->request->is('post')) {

			$this->Menu->set($this->request->data);
			if ($this->Menu->Validation()) {
				$this->Menu->id = $id;
				if ($this->Menu->save($this->request->data)) {
					$this->Session->setFlash('Menu Added Successfully!', 'message_good');
					$this->redirect(array('controller' => 'Menu', 'action' => 'index'));
				}
			} else {
				$this->Session->setFlash('Menu Not Added Please Try Again!', 'message_bad');
			}
		} else {
			$this->Menu->recursive = 0;
			$result = $this->Menu->find('first', array(
				'contain' => array(),
				'conditions' => array('Menu.id' => $id),
			));

			if (empty($result)) {
				$this->Session->setFlash('Invalid Menu ID!', 'message_bad');
				$this->redirect(array('controller' => 'Menu', 'action' => 'index'));
			}
			$this->request->data = $result;
		}

		$this->InformationPage = ClassRegistry::init('InformationPage');
		$content_list = $this->InformationPage->find('list', array(
			'fields' => array('id', 'title'),
			'conditions' => array('status' => 1),
		));

		$this->set('Content_Link', $content_list);

	}

	public function admin_SortMenu() {
		$this->autoRender = false;
		$this->layout = "ajax";
		$return_menu = '';
		if (isset($_POST['doMenuSort'])):
			$i = 0;
			foreach ($_POST['list'] as $k => $v):
				$i++;
				$data['Menu']['parent_id'] = intval($v);
				$data['Menu']['positions'] = intval($i);
				$this->Menu->id = $k;
				$this->Menu->save($data);
			endforeach;
		endif;

		$return_menu = $this->General->getSortMenuList();
		return $return_menu;
	}

	public function admin_RemoveMenu() {
		$this->autoRender = false;
		$this->layout = "ajax";
		$return_menu = '';
		if (isset($_POST['menu_id'])):
			$this->Menu->deleteAll(array('Menu.parent_id' => $_POST['menu_id']), false);
			$this->Menu->delete(array('Menu.id' => $_POST['menu_id']), false);
		endif;
		$return_menu = $this->General->getSortMenuList();
		return $return_menu;
	}

	public function admin_LoadMenu() {
		$this->autoRender = false;
		$this->layout = "ajax";
		$return_menu = '';
		if (isset($_POST['getmenus'])):
			$return_menu = $this->General->getSortMenuList();
		endif;
		$this->Session->setFlash('Menu Updated Successfully', 'message_good');
		return $return_menu;

	}

}