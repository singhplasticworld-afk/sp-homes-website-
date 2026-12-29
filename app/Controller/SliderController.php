<?php
class SliderController extends AppController {
	var $name = 'Slider';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();

		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';
	}

	public function admin_index() {

		$this->layout = 'admin_default_layout';
		$this->Slider->recursive = 0;
		$this->paginate = array(
			'conditions' => '',
			'limit' => PAGINATION_LIMIT_ADMIN,
			'order' => 'Slider.sort_order ASC',
		);

		$this->set('results', $this->paginate('Slider'));
	}

	public function admin_add() {

		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('post')) {
		    //pr($this->request->data); die;
			$this->Slider->set($this->request->data);

			$this->Slider->create();

			if(isset($_FILES['video']['name']) && $_FILES['video']['name']!="")
            {   
                

                $ext = explode('.', $_FILES['video']['name']);
                $path = WWW_ROOT . "files/video/";
                /*$fname = "career_file" . time() .".". end($ext);*/
                $fname = "video_" . time() .".". end($ext);
                move_uploaded_file($_FILES['video']['tmp_name'], $path . $fname); 
                $video_file = "files/video/".$fname;


            }else{
                $video_file="";
            
            }
            $this->request->data['Slider']['video']=$video_file;

			if ($this->Slider->save($this->request->data)) {
				$this->Session->setFlash('Slider Added Successfully!', 'message_good');
				$this->redirect(array('action' => 'index'));
			}

		}
	}

	public function admin_multiple_delete() {
		$this->layout = 'admin_default_layout';
		$this->autoRender = false;
		$Session_data = $this->Session->read('Auth.Admin');
		if (empty($Session_data)) {
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}
		if ($this->request->is('post')) {
			$model = $this->request->data['model'];
			if (!empty($model)) {
				$this->model = ClassRegistry::init($model);
				foreach ($this->request->data['data_id'] as $Id) {
					$this->model->delete($Id, false);
				}
				$this->Session->setFlash('Records are successfully deleted', 'message_good');
				$this->redirect($this->referer());
			} else {
				$this->Session->setFlash('Invalid ' . $model, 'message_bad');
				$this->redirect($this->referer());
			}
		}
	}

	public function admin_edit($id = null) {
		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}

		$this->Slider->id = $id;
		if (empty($this->Slider->id)) {
			$this->Session->setFlash('Invalid Slider !', 'message_bad');
			$this->redirect(array('action' => 'index'));
		}
        
		if ($this->request->is('put') || $this->request->is('post')) {
		    //pr($_FILES); die;
		    
		    $video_file="";
   
		    if(isset($_FILES['video']['name']) && $_FILES['video']['name']!="")
            {   
                $ext = explode('.', $_FILES['video']['name']);
                $path = WWW_ROOT . "files/video/";
                $fname = "video_" . time() .".". end($ext);
                move_uploaded_file($_FILES['video']['tmp_name'], $path . $fname); 
                $video_file = "files/video/".$fname;
                
               
                $video_data = $this->Slider->find('first',array(
                	'contain' => array(),
                	'fields' => array('video'),
                	'conditions' => array('id' => $id)
                ));

                $video_name = pathinfo($video_data['Slider']['video'], PATHINFO_BASENAME);
                 if(file_exists($path.$video_name) && !empty($video_name)){
                       unlink($path.$video_name); 
                  }
                 
            }
            
            $this->request->data['Slider']['video'] = $video_file;
            
            if(empty($this->request->data['Slider']['video'])){
                unset($this->request->data['Slider']['video']);
            }
		    
			if ($this->Slider->save($this->request->data)) {
			    
				$this->Session->setFlash('Slider Updated Successfully!', 'message_good');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash('Slider Not Saved Please Try Again!', 'message_bad');
			}

		} else {
			$Slider = $this->Slider->find('first', array(
				'contain' => array(),
				'conditions' => array('id' => $id),
			));
			if (empty($Slider)) {
				$this->Session->setFlash('Invalid Slider !', 'message_bad');
				$this->redirect(array('action' => 'index'));
			}
			//pr($Slider); die;
			$this->request->data = $Slider;

			if (isset($this->request->data['Slider']['image']) && is_file(DIR_IMAGE . $this->request->data['Slider']['image'])) {
				$this->request->data['Slider']['thumb1'] = $this->General->CropImage($this->request->data['Slider']['image'], 100, 100);
			} elseif (is_file(DIR_IMAGE . $Slider['Slider']['image'])) {
				$this->request->data['Slider']['thumb1'] = $this->General->CropImage($Slider['Slider']['image'], 100, 100);
			} else {
				$this->request->data['Slider']['thumb1'] = $this->General->CropImage('no_image.png', 100, 100);
			}
		}
	}

}