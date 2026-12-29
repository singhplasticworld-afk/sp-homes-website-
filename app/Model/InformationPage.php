<?php
class InformationPage extends AppModel {
	public $name = 'InformationPage';
	public $useTable = 'information_page';
	public $primaryKey = 'id';

	public function afterSave($created, $option = array()) {

		$Data = $this->find('all', array(
			'contain' => array(),
			'conditions' => array('status' => '1'),
			'order' => 'sort_order ASC',
		));

		Cache::delete($this->useTable);
		Cache::write($this->useTable, $Data);

	}

	function afterDelete() {
		Cache::delete($this->useTable);
	}
}