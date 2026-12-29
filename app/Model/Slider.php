<?php
class Slider extends AppModel {
	public $name = 'Slider';
	public $useTable = 'slider';
	public $primaryKey = 'id';

	public function afterSave($created, $option = array()) {

		$Data = $this->find('all', array(
			'contain' => array(),
			'conditions' => array('status' => '1'),
			'order' => array('sort_order ASC'),
		));

		Cache::delete($this->useTable);
		Cache::write($this->useTable, $Data);

	}

	function afterDelete() {
		Cache::delete($this->useTable);
	}

}