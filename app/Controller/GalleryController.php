<?php 

	class GalleryController extends AppController

	{

	    var $name = 'Gallery';

	    public function beforeFilter()

	    {

	        parent::beforeFilter();

	        $this->Auth->allow('index');

	    } 



		public function index()

		{

			$this->layout='front_home_layout';

			$this->set('meta_title',$this->General->GetConfigValue('config_meta_title'));
	        $this->set('meta_keyword',$this->General->GetConfigValue('config_meta_keyword'));
	        $this->set('meta_description',$this->General->GetConfigValue('config_meta_description'));

		}	

	}   

 ?>