<?php
class User extends AppModel {
	public $name = 'User';
	public $useTable = 'users';
	public $primaryKey = 'id';

	public function beforeSave($options = array()) {
		if (isset($this->data[$this->alias]['password'])) {
			$this->data[$this->alias]['password'] = Security::hash($this->data[$this->alias]['password'], null, true);
		}
		return true;
	}



	 /*var $belongsTo = array(
	        'State' => array(
	           'className' => 'State',
	           'foreignKey' => 'state_id'
	        ),
	        'City' => array(
	           'className' => 'City',
	           'foreignKey' => 'city_id'
	        ),
	      
	    );


	  var $hasMany = array(
	         'Route' => array(
	             'className' => 'Route',
	             'foreignKey' => 'user_id'
	         ),
	     );*/
	 
	 
	
	

}