<?php
class ProductDetail extends AppModel {
	public $name = 'ProductDetail';
	public $useTable = 'product_detail';
	public $primaryKey = 'id';

    var $belongsTo = array(
		'Product' => array(
			'className' => 'Product',
			'foreignKey' => 'product_detail_id',
		),
	);

}