<?php
class AboutController extends AppController {
	var $name = 'About';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();

		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';
	}

	public function index() {

		$this->layout='front_child_layout';

		$this->set('meta_title',$this->General->GetConfigValue('config_about_meta_title'));

	    $this->set('meta_keyword',$this->General->GetConfigValue('config_about_meta_keyword'));

	    $this->set('meta_description',$this->General->GetConfigValue('config_about_meta_description'));

		$about = $this->About->find('first', array(
				'contain' => array(),
		));
		$this->set('about',$about);
		
		$this->AboutData = ClassRegistry::init('AboutData');
		$about_data = $this->AboutData->find('all', array(
				'contain' => array(),
				'order' => 'AboutData.sort_order ASC',
				'conditions' => array('AboutData.status' => 1),
		));
		$this->set('about_data',$about_data);

	}

	public function admin_edit($id = null) {
		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		$this->About->id = $id;
		if (empty($id)) {
			$this->Session->setFlash('Invalid About!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('put') || $this->request->is('post')) {

			//Cache::delete('footer_block');

			if ($this->About->save($this->request->data)) {
				$this->Session->setFlash('About Content Updated Successfully!', 'message_good');
				$this->redirect(array('action' => 'edit', '1'));
			} else {
				$this->Session->setFlash('About Content Not Updated Please Try Again!', 'message_bad');
			}

		} else {
			$result = $this->About->find('first', array(
				'contain' => array(),
				'conditions' => array('About.id' => $id),
			));

			if (count($result) == 0) {
				$this->Session->setFlash('Invalid About Content!', 'message_bad');
				$this->redirect(array('action' => 'index'));
			}
			$this->request->data = $result;

		}

		/*if (isset($this->request->data['About']['home_about_image']) && is_file(DIR_IMAGE . $this->request->data['About']['home_about_image'])) {
			$this->request->data['About']['thumb1'] = $this->General->CropImage($this->request->data['About']['home_about_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result['About']['home_about_image'])) {
			$this->request->data['About']['thumb1'] = $this->General->CropImage($result['About']['home_about_image'], 100, 100);
		} else {
			$this->request->data['About']['thumb1'] = $this->General->CropImage('no_image.png', 100, 100);
		}*/
		
		if (isset($this->request->data['About']['about_image']) && is_file(DIR_IMAGE . $this->request->data['About']['about_image'])) {
			$this->request->data['About']['thumb2'] = $this->General->CropImage($this->request->data['About']['about_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result['About']['about_image'])) {
			$this->request->data['About']['thumb2'] = $this->General->CropImage($result['About']['about_image'], 100, 100);
		} else {
			$this->request->data['About']['thumb2'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		
	}

}