<?php
class Menu extends AppModel {
	public $name = 'Menu';
	public $useTable = 'menu';
	public $primaryKey = 'id';

	var $validate = array();

	function Validation() {
		$validate1 = array(
			'menu_name' => array(
				'mustNotEmpty' => array(
					'rule' => 'notBlank',
					'message' => 'This field is required',
					'last' => true),
			),
			'content_type' => array(
				'mustNotEmpty' => array(
					'rule' => array('comparison', '!=', ''),
					'message' => 'This field is required',
					'last' => true),
			),
		);
		$this->validate = $validate1;
		return $this->validates();
	}

	public function afterSave($created, $option = array()) {

		Cache::delete('main_menu');

	}

	function afterDelete() {
		Cache::delete('main_menu');
	}
}