<?php

class FaqController extends AppController {

	var $name = 'Faq';

	public $msgs = array();



	public function beforeFilter() {

		parent::beforeFilter();



		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';



		$this->Auth->allow();



		if (isset($this->Security) && ($this->RequestHandler->isAjax() || $this->RequestHandler->isPost())) {

			$this->Security->validatePost = false;

			$this->Security->enabled = false;

			$this->Security->csrfCheck = false;

		}

	}


	public function index()
	{
		$this->layout='front_child_layout';



		$this->set('meta_title','Faq');



	    $this->set('meta_keyword','Faq');



	    $this->set('meta_description','Faq');
	}



}