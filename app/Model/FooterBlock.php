<?php
class FooterBlock extends AppModel {
	public $name = 'FooterBlock';
	public $useTable = 'footer_area';
	public $primaryKey = 'id';

	public function afterSave($created, $option = array()) {

		$Data = $this->find('first', array(
			'contain' => array(),
		));

		Cache::delete($this->useTable);
		Cache::write($this->useTable, $Data);

	}

	function afterDelete() {
		Cache::delete($this->useTable);
	}

}