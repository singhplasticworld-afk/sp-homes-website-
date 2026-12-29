<?php 
	class HomeController extends AppController
	{
	    var $name = 'Home';
		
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
            
            //Slider Section
    		$this->Slider=ClassRegistry::init('Slider');
    		$slider=$this->Slider->find('all',array(
    		'contain' => array(),
    		'conditions'=>array('Slider.status'=>1),
    		'order' => 'Slider.sort_order ASC' 
    		));
    		$this->set('slider',$slider);
    		
    		//Our Product Videos
    		$this->Video=ClassRegistry::init('Video');
    		$video=$this->Video->find('all',array(
    		'contain' => array(),
    		'conditions'=>array('Video.status'=>1),
    		'order' => 'Video.sort_order ASC' 
    		));
    		$this->set('video',$video);
    		
    		//Testimonial Section 
			$this->Testimonial = ClassRegistry::init('Testimonial');
			$testimonial = $this->Testimonial->find('all',array(
						'contain' => array(),
						'conditions' => array('Testimonial.status' => 1),
						'order' => 'Testimonial.sort_order ASC',
			));
			$this->set('testimonial',$testimonial);
	        
	        
	        //About Section
			$this->About = ClassRegistry::init('About');
			$about = $this->About->find('first', array(
					'contain' => array(),
			));
			$this->set('about',$about);
			
			//About Data Section
			$this->AboutData = ClassRegistry::init('AboutData');
			$about_data = $this->AboutData->find('all', array(
					'contain' => array(),
					'order' => 'AboutData.sort_order ASC',
					'conditions' => array('AboutData.status' => 1),
			));
			$this->set('about_data',$about_data);
			
			//Bath Houseware Combo Section
			$this->BathHouseWare = ClassRegistry::init('BathHouseWare');
			$bathHouseWare = $this->BathHouseWare->find('first', array(
					'contain' => array(),
			));
			$this->set('bathHouseWare',$bathHouseWare);
			
			//Blog Section
			$this->Blog = ClassRegistry::init('Blog');
			$latest_blog = $this->Blog->find('all', array(
					'contain' => array(),
					'order' => 'Blog.sort_order DESC',
					'conditions' => array('Blog.status' => 1),
					'limit' => 2,
			));
			$this->set('latest_blog',$latest_blog);
			
			$this->Blog = ClassRegistry::init('Blog');
			$blog = $this->Blog->find('all', array(
					'contain' => array(),
					//'order' => 'Blog.sort_order ASC',
					'order' => 'rand()',
					'conditions' => array('Blog.status' => 1),
					'limit' => 3,
			));
			$this->set('blog',$blog);
			
    		//Product Section
			$this->Product = ClassRegistry::init('Product');
			$product = $this->Product->find('all', array(
					'contain' => array(),
					'order' => 'Product.sort_order ASC',
					'conditions' => array('Product.status' => 1,'Product.show_home_page_pro' => 1),
			));
			$this->set('product',$product);
		}	
	}   
 ?>