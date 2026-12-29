<?php
class ChangeStatusController extends AppController {
	var $name = 'ChangeStatus';

	public function admin_changed_status($id = null) {
		$this->autoRender = false;

		if ($this->request->is('post') && $this->request->is('ajax')) {
			$this->layout = "ajax";
			$model = $this->request->data['model'];
			$this->$model = ClassRegistry::init($model);
			if (!empty($id)) {
				$this->$model->id = $id;
				$this->$model->saveField('status', $this->request->data['status'], false);
				$this->Session->setFlash('Status updated Successfully!', 'message_good');
				return 1;
			} else {
				return 0;
			}
		} else {
			return 0;
		}
	}

}

?>