<?php
class BathHouseWareController extends AppController {
	var $name = 'BathHouseWare';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();

		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';
	}
	
	public function admin_edit($id = null) {
		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		$this->BathHouseWare->id = $id;
		if (empty($id)) {
			$this->Session->setFlash('Invalid Bath House Ware Combo!', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('put') || $this->request->is('post')) 
		{
			if ($this->BathHouseWare->save($this->request->data)) {
				$this->Session->setFlash('Content Updated Successfully!', 'message_good');
				$this->redirect(array('action' => 'edit', '1'));
			} else {
				$this->Session->setFlash('Content Not Updated Please Try Again!', 'message_bad');
			}

		} else {
			$result = $this->BathHouseWare->find('first', array(
				'contain' => array(),
				'conditions' => array('BathHouseWare.id' => $id),
			));

			if (count($result) == 0) {
				$this->Session->setFlash('Invalid Content!', 'message_bad');
				$this->redirect(array('action' => 'index'));
			}
			$this->request->data = $result;

		}
	}

}