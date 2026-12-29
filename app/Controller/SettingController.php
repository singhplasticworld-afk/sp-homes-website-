<?php
class SettingController extends AppController {
	var $name = 'Setting';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();

		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';
	}

	public function admin_edit($code = null) {

		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		$result = $this->Setting->find('all', array(
			'contain' => array(),
			'conditions' => array('Setting.code' => $code),
		));

		$result = Set::extract('/Setting/.', $result);

		

		if ($this->request->is('put') || $this->request->is('post')) {

			Cache::delete('configarray_data');
			$this->Setting->set($this->request->data);
			if ($this->Setting->Validation()) {

				foreach ($this->request->data['Setting'] as $key => $value) {

					if (isset($result) && !empty($result)) {

						foreach ($result as $k => $val) {
							if ($val['config_key'] == $key) {
								$this->Setting->id = $val['id'];
								$this->Setting->saveField('config_value', $value);
							}

						}
					}
				}
				$this->Session->setFlash('Setting Added Successfully!', 'message_good');
				$this->redirect(array('controller' => 'Setting', 'action' => 'edit', 'config'));
			} else {
				$this->Session->setFlash('Setting Not Updated Please Try Again!', 'message_bad');
			}
		}

		if (isset($this->request->data['Setting']['config_logo']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_logo'])) {
			$this->request->data['Setting']['thumb1'] = SITE_URL."files/".$result[0]['config_value'];
		} elseif (is_file(DIR_IMAGE . $result[0]['config_value'])) {
			$this->request->data['Setting']['thumb1'] = SITE_URL."files/".$result[0]['config_value'];
		} else {
			$this->request->data['Setting']['thumb1'] = $this->General->CropImage('no_image.png', 100, 100);
		}

		if (isset($this->request->data['Setting']['config_fav_icon']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_fav_icon'])) {
			$this->request->data['Setting']['thumb2'] = $this->General->CropImage($this->request->data['Setting']['config_fav_icon'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[1]['config_value'])) {
			$this->request->data['Setting']['thumb2'] = $this->General->CropImage($result[1]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb2'] = $this->General->CropImage('no_image.png', 100, 100);
		}

		if (isset($this->request->data['Setting']['config_front_logo']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_front_logo'])) {
			$this->request->data['Setting']['thumb3'] = SITE_URL."files/".$result[13]['config_value'];
		} elseif (is_file(DIR_IMAGE . $result[13]['config_value'])) {
			$this->request->data['Setting']['thumb3'] = SITE_URL."files/".$result[13]['config_value'];
		} else {
			$this->request->data['Setting']['thumb3'] = $this->General->CropImage('no_image.png', 100, 100);
		}

		if (isset($this->request->data['Setting']['config_footer_logo']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_footer_logo'])) {
			$this->request->data['Setting']['thumb4'] = SITE_URL."files/".$result[45]['config_value'];
		} elseif (is_file(DIR_IMAGE . $result[45]['config_value'])) {
			$this->request->data['Setting']['thumb4'] = SITE_URL."files/".$result[45]['config_value'];
		} else {
			$this->request->data['Setting']['thumb4'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		
		if (isset($this->request->data['Setting']['config_about_banner_image']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_about_banner_image'])) {
			$this->request->data['Setting']['thumb5'] = $this->General->CropImage($this->request->data['Setting']['config_about_banner_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[41]['config_value'])) {
			$this->request->data['Setting']['thumb5'] = $this->General->CropImage($result[41]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb5'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		if (isset($this->request->data['Setting']['config_mission_vision_banner_image']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_mission_vision_banner_image'])) {
			$this->request->data['Setting']['thumb6'] = $this->General->CropImage($this->request->data['Setting']['config_mission_vision_banner_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[129]['config_value'])) {
			$this->request->data['Setting']['thumb6'] = $this->General->CropImage($result[129]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb6'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		if (isset($this->request->data['Setting']['config_our_team_banner_image']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_our_team_banner_image'])) {
			$this->request->data['Setting']['thumb7'] = $this->General->CropImage($this->request->data['Setting']['config_our_team_banner_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[135]['config_value'])) {
			$this->request->data['Setting']['thumb7'] = $this->General->CropImage($result[135]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb7'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		if (isset($this->request->data['Setting']['config_client_rel_banner_image']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_client_rel_banner_image'])) {
			$this->request->data['Setting']['thumb8'] = $this->General->CropImage($this->request->data['Setting']['config_client_rel_banner_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[139]['config_value'])) {
			$this->request->data['Setting']['thumb8'] = $this->General->CropImage($result[139]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb8'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		
		if (isset($this->request->data['Setting']['config_client_banner_image']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_client_banner_image'])) {
			$this->request->data['Setting']['thumb9'] = $this->General->CropImage($this->request->data['Setting']['config_client_banner_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[40]['config_value'])) {
			$this->request->data['Setting']['thumb9'] = $this->General->CropImage($result[40]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb9'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		if (isset($this->request->data['Setting']['config_infra_structure_banner_image']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_infra_structure_banner_image'])) {
			$this->request->data['Setting']['thumb10'] = $this->General->CropImage($this->request->data['Setting']['config_infra_structure_banner_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[150]['config_value'])) {
			$this->request->data['Setting']['thumb10'] = $this->General->CropImage($result[150]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb10'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		if (isset($this->request->data['Setting']['config_career_banner_image']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_career_banner_image'])) {
			$this->request->data['Setting']['thumb11'] = $this->General->CropImage($this->request->data['Setting']['config_career_banner_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[95]['config_value'])) {
			$this->request->data['Setting']['thumb11'] = $this->General->CropImage($result[95]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb11'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		
		if (isset($this->request->data['Setting']['config_product_banner_image']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_product_banner_image'])) {
			$this->request->data['Setting']['thumb12'] = $this->General->CropImage($this->request->data['Setting']['config_product_banner_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[76]['config_value'])) {
			$this->request->data['Setting']['thumb12'] = $this->General->CropImage($result[76]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb12'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		if (isset($this->request->data['Setting']['config_video_banner_image']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_video_banner_image'])) {
			$this->request->data['Setting']['thumb13'] = $this->General->CropImage($this->request->data['Setting']['config_video_banner_image'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[153]['config_value'])) {
			$this->request->data['Setting']['thumb13'] = $this->General->CropImage($result[153]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb13'] = $this->General->CropImage('no_image.png', 100, 100);
		}

		if (isset($this->request->data['Setting']['config_contact_banner']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_contact_banner'])) {
			$this->request->data['Setting']['thumb14'] = $this->General->CropImage($this->request->data['Setting']['config_contact_banner'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[50]['config_value'])) {
			$this->request->data['Setting']['thumb14'] = $this->General->CropImage($result[50]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb14'] = $this->General->CropImage('no_image.png', 100, 100);
		}
		
		if (isset($this->request->data['Setting']['config_download_brochure']) && is_file(DIR_IMAGE . $this->request->data['Setting']['config_download_brochure'])) {
			$this->request->data['Setting']['thumb15'] = $this->General->CropImage($this->request->data['Setting']['config_download_brochure'], 100, 100);
		} elseif (is_file(DIR_IMAGE . $result[166]['config_value'])) {
			$this->request->data['Setting']['thumb15'] = $this->General->CropImage($result[166]['config_value'], 100, 100);
		} else {
			$this->request->data['Setting']['thumb15'] = $this->General->CropImage('no_image.png', 100, 100);
		}

		//pr($result); die;

	}

}