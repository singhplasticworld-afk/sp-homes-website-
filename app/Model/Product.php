<?php
class Product extends AppModel {
	public $name = 'Product';
	public $useTable = 'product';
	public $primaryKey = 'id';

    var $hasMany = array(
		'ProductImage' => array(
			'className' => 'ProductImage',
			'foreignKey' => 'product_id',
		),
		'ProductDetail' => array(
			'className' => 'ProductDetail',
			'foreignKey' => 'product_detail_id',
		),
	);
}