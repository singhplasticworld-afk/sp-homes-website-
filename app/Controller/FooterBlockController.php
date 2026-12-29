<?php
class FooterBlockController extends AppController {
	var $name = 'FooterBlock';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();

		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';
	}

	public function admin_index() {

	}

	public function admin_edit($id = null) {
		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		$this->FooterBlock->id = $id;
		if (empty($id)) {
			$this->Session->setFlash('Invalid FooterBlock!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('put') || $this->request->is('post')) {

			Cache::delete('footer_block');

			if ($this->FooterBlock->save($this->request->data)) {
				$this->Session->setFlash('Footer Updated Successfully!', 'message_good');
				$this->redirect(array('action' => 'edit', '1'));
			} else {
				$this->Session->setFlash('Footer Not Updated Please Try Again!', 'message_bad');
			}

		} else {
			$result = $this->FooterBlock->find('first', array(
				'contain' => array(),
				'conditions' => array('FooterBlock.id' => $id),
			));

			if (count($result) == 0) {
				$this->Session->setFlash('Invalid Footer!', 'message_bad');
				$this->redirect(array('action' => 'index'));
			}
			$this->request->data = $result;

		}
		
        if (isset($this->request->data['FooterBlock']['footer_logo']) && is_file(DIR_IMAGE . $this->request->data['FooterBlock']['footer_logo'])) {
				$this->request->data['FooterBlock']['thumb3'] = $this->General->CropImage($this->request->data['FooterBlock']['footer_logo'], 100, 100);
			} elseif (is_file(DIR_IMAGE . $result['FooterBlock']['footer_logo'])) {
				$this->request->data['FooterBlock']['thumb3'] = $this->General->CropImage($result['FooterBlock']['footer_logo'], 100, 100);
			} else {
				$this->request->data['FooterBlock']['thumb3'] = $this->General->CropImage('no_image.png', 100, 100);
			}
	}

}