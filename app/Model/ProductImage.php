<?php
class ProductImage extends AppModel {
	public $name = 'ProductImage';
	public $useTable = 'colour_vise_product';
	public $primaryKey = 'id';

    var $belongsTo = array(
		'Product' => array(
			'className' => 'Product',
			'foreignKey' => 'product_id',
		),
	);

}