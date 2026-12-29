<?php

App::uses('Component', 'Controller');

class GeneralComponent extends Component {

	public $showMsg;

	public $components = array('Session');





	public function MeetingType($meeting_type_id='')

	{	

		$meeting_type[1]="Interested";

		$meeting_type[2]="Not Interested";

		$meeting_type[3]="Appointed";



		return (isset($meeting_type[$meeting_type_id])?$meeting_type[$meeting_type_id]:'');

	}







	public function getRandomString($user_id = 0) {



		$alphabet = 'abcdefghijklmnopqrstuvwxyz';

		$numbers = '0123456789';



		$value = '';

		for ($i = 0; $i < 3; $i++) {

			$value .= substr($alphabet, rand(0, strlen($alphabet) - 1), 1);

		}

		for ($i = 0; $i < 2; $i++) {

			$value .= substr($numbers, rand(0, strlen($numbers) - 1), 1);

		}



		$return = $value . $user_id;



		return $return;



	}



	public function deleteFile($file) {



		// init

		$url = '';



		// if passed full absolute url

		// if passed a full absolute folder

		if (file_exists($file)) {

			$url = $file;

		}



		// add root to folder

		if (file_exists(WWW_ROOT . $file)) {

			$url = WWW_ROOT . $file;

		}



		// echo $url; die;

		//echo 'here';



		// valid url

		if ($url != '' && file_exists($url)) {

			@unlink($url);

		}

	}



	public function GetConfigCacheData($CacheName) {

		$CacheConfigData = Cache::read($CacheName);



		if (isset($CacheConfigData) && !empty($CacheConfigData)) {

			return $CacheConfigData;

		} else {

			$this->Setting = ClassRegistry::init('Setting');



			$configData = $this->Setting->find('all', array(

				'contain' => array(),

				'conditions' => array('code' => 'config'),

			));



			$configData = Set::extract('/Setting/.', $configData);



			$tempArr = array();



			foreach ($configData as $key => $val) {

				$tempArr[$val['config_key']] = $val['config_value'];

			}



			Cache::delete('config_data');

			Cache::write('config_data', $tempArr);



			return $tempArr;



		}

	}



	public function GetFooterCacheData($CacheName) {

		$FooterData = Cache::read($CacheName);



		if (isset($FooterData) && !empty($FooterData)) {

			return $FooterData;

		} else {

			$this->FooterBlock = ClassRegistry::init('FooterBlock');



			$FooterData = $this->FooterBlock->find('first', array(

				'contain' => array(),

				'conditions' => array('FooterBlock.id' => '1'),

			));



			Cache::delete('footer_data');

			Cache::write('footer_data', $FooterData);



			return $FooterData;

		}

	}



	public function GetOrderStatusCacheData($CacheName) {

		$OrderStatusData = Cache::read($CacheName);



		if (isset($OrderStatusData) && !empty($OrderStatusData)) {

			return $OrderStatusData;

		} else {

			$this->OrderStatus = ClassRegistry::init('OrderStatus');



			$OrderStatusData = $this->OrderStatus->find('all', array(

				'contain' => array(),

				'conditions' => array('OrderStatus.status' => '1'),

			));



			Cache::delete('order_status_data');

			Cache::write('order_status_data', $OrderStatusData);



			return $OrderStatusData;

		}

	}



	public function GetBlockCacheData($CacheName) {

		$BlockData = Cache::read($CacheName);



		if (isset($BlockData) && !empty($BlockData)) {

			return $BlockData;

		} else {

			$this->Block = ClassRegistry::init('Block');



			$BlockData = $this->Block->find('all', array(

				'contain' => array(),

				'conditions' => array('Block.status' => '1'),

			));



			Cache::delete('block_data');

			Cache::write('block_data', $BlockData);



			return $BlockData;

		}

	}



	public function GetBlogCacheData($CacheName) {

		$BlogData = Cache::read($CacheName);



		if (isset($BlogData) && !empty($BlogData)) {

			return $BlogData;

		} else {

			$this->BlogPost = ClassRegistry::init('BlogPost');



			$BlogData = $this->BlogPost->find('all', array(

				'contain' => array(),

				'conditions' => array('BlogPost.status' => '1'),

			));



			Cache::delete('blog_data');

			Cache::write('blog_data', $BlogData);



			return $BlogData;

		}

	}



	public function GetSliderCacheData($CacheName) {

		$SliderData = Cache::read($CacheName);



		if (isset($SliderData) && !empty($SliderData)) {

			return $SliderData;

		} else {



			$this->Slider = ClassRegistry::init('Slider');



			$SliderData = $this->Slider->find('all', array(

				'contain' => array(),

				'conditions' => array('status' => '1'),

				'order' => 'Slider.sort_order ASC',

			));



			Cache::delete('slider_data');

			Cache::write('slider_data', $SliderData);



			return $SliderData;



		}

	}



	public function GetTestimonialCacheData($CacheName) {

		$testimonialData = Cache::read($CacheName);



		if (isset($testimonialData) && !empty($testimonialData)) {

			return $testimonialData;

		} else {



			$this->Testimonial = ClassRegistry::init('Testimonial');



			$testimonialData = $this->Testimonial->find('all', array(

				'contain' => array(),

				'conditions' => array('status' => '1', 'approved' => '1'),

				'order' => 'Testimonial.sort_order ASC',

			));



			Cache::delete('testimonial_data');

			Cache::write('testimonial_data', $testimonialData);



			return $testimonialData;



		}

	}



	public function GetCategoryCacheData($CacheName, $parent_id = 0) {

		$CategoryData = Cache::read($CacheName);



		$this->Category = ClassRegistry::init('Category');



		if (isset($CategoryData) && !empty($CategoryData) && $parent_id == 0) {

			foreach ($CategoryData as $key => $cat) {

				$child_cat_count = $this->Category->find('count', array(

					'contain' => array(),

					'conditions' => array('status' => '1', 'parent_id' => $cat['Category']['id']),

				));



				if ($child_cat_count > 0) {

					$CategoryData[$key]['Category']['is_child'] = 1;

				} else {

					$CategoryData[$key]['Category']['is_child'] = 0;

				}

			}

			//$CategoryData = Set::extract('/Category/.', $CategoryData);

			return $CategoryData;

		} else if ($parent_id == 0) {



			$CategoryData = $this->Category->find('all', array(

				'contain' => array(),

				'fields' => array('Category.id', 'Category.name', 'Category.menu_name', 'Category.short_description', 'Category.image', 'Category.seo_url', 'Category.app_image', 'Category.status', 'Category.parent_id'),

				'conditions' => array('status' => '1', 'parent_id' => $parent_id),

				'order' => 'Category.sort_order ASC',

			));



			foreach ($CategoryData as $key => $cat) {

				$child_cat_count = $this->Category->find('count', array(

					'contain' => array(),

					'conditions' => array('status' => '1', 'parent_id' => $cat['Category']['id']),

				));



				if ($child_cat_count > 0) {

					$CategoryData[$key]['Category']['is_child'] = 1;

				} else {

					$CategoryData[$key]['Category']['is_child'] = 0;

				}

			}

			//  $CategoryData = Set::extract('/Category/.', $CategoryData);



			Cache::delete($CacheName);

			Cache::write($CacheName, $CategoryData);



			return $CategoryData;

		} else if ($parent_id != 0) {



			$this->Category = ClassRegistry::init('Category');



			$CategoryData = $this->Category->find('all', array(

				'contain' => array(),

				'fields' => array('Category.id', 'Category.name', 'Category.menu_name', 'Category.short_description', 'Category.image', 'Category.seo_url', 'Category.app_image', 'Category.status', 'Category.parent_id'),

				'conditions' => array('status' => '1', 'parent_id' => $parent_id),

				'order' => 'Category.sort_order ASC',

			));



			foreach ($CategoryData as $key => $cat) {

				$child_cat_count = $this->Category->find('count', array(

					'conditions' => array('status' => '1', 'parent_id' => $cat['Category']['id']),

					'contain' => array(),

				));



				if ($child_cat_count > 0) {

					$CategoryData[$key]['Category']['is_child'] = 1;

				} else {

					$CategoryData[$key]['Category']['is_child'] = 0;

				}

			}

			//  $CategoryData = Set::extract('/Category/.', $CategoryData);



			return $CategoryData;

		}

	}



	public function GetCountryCacheData($CacheName) {

		$CountryData = Cache::read($CacheName);



		if (isset($CountryData) && !empty($CountryData)) {

			return $CountryData;

		} else {



			$this->Country = ClassRegistry::init('Country');



			$CountryData = $this->Country->find('all', array(

				'contain' => array(),

				'conditions' => array('status' => '1'),

				'order' => 'Country.name ASC',

			));



			Cache::delete('country_data');

			Cache::write('country_data', $CountryData);



			return $CountryData;



		}

	}



	public function GetPeriodCacheData($CacheName) {

		$PeriodData = Cache::read($CacheName);



		if (isset($PeriodData) && !empty($PeriodData)) {

			return $PeriodData;

		} else {



			$this->Period = ClassRegistry::init('Period');



			$PeriodData = $this->Period->find('all', array(

				'contain' => array(),

				'conditions' => array('Period.status' => 1),

				'order' => 'Period.name ASC',

			));



			Cache::delete('period_data');

			Cache::write('period_data', $PeriodData);



			return $PeriodData;



		}

	}



	public function GetTimeSlotCacheData($CacheName) {

		$TimeSlot = Cache::read($CacheName);



		if (isset($TimeSlot) && !empty($TimeSlot)) {

			return $TimeSlot;

		} else {



			$this->TimeSlot = ClassRegistry::init('TimeSlot');



			$TimeSlot = $this->TimeSlot->find('all', array(

				'contain' => array(),

				'conditions' => array('status' => '1'),

				'order' => 'TimeSlot.time_slot_start ASC',

			));



			Cache::delete('period_data');

			Cache::write('period_data', $TimeSlot);



			return $TimeSlot;



		}

	}



	public function GetStateCacheData($CacheName) {

		$StateData = Cache::read($CacheName);



		if (isset($StateData) && !empty($StateData)) {

			return $StateData;

		} else {



			$this->State = ClassRegistry::init('State');



			$StateData = $this->State->find('all', array(

				'conditions' => array('State.status' => 1, 'State.id' => 49),

				'order' => 'State.name ASC',

			));



			Cache::delete('state_data');

			Cache::write('state_data', $StateData);



			return $StateData;



		}

	}



	public function GetDistrictCacheData($CacheName) {

		$DistrictData = Cache::read($CacheName);



		if (isset($DistrictData) && !empty($DistrictData)) {

			return $DistrictData;

		} else {



			$this->District = ClassRegistry::init('District');



			$DistrictData = $this->District->find('all', array(

				'conditions' => array('District.status' => 1),

				'order' => 'District.name ASC',

			));



			Cache::delete('district_data');

			Cache::write('district_data', $DistrictData);



			return $DistrictData;



		}

	}



	public function GetZoneCacheData($CacheName) {

		$ZoneData = Cache::read($CacheName);



		if (isset($ZoneData) && !empty($ZoneData)) {

			return $ZoneData;

		} else {



			$this->Zone = ClassRegistry::init('Zone');



			$ZoneData = $this->Zone->find('all', array(

				'conditions' => array('Zone.status' => '1'),

				'order' => 'Zone.name ASC',

			));



			Cache::delete('zone_data');

			Cache::write('zone_data', $ZoneData);



			return $ZoneData;



		}

	}



	public function GetCityCacheData($CacheName) {

		$CityData = Cache::read($CacheName);



		if (isset($CityData) && !empty($CityData)) {

			return $CityData;

		} else {



			$this->City = ClassRegistry::init('City');



			$CityData = $this->City->find('all', array(

				'conditions' => array('City.status' => 1),

				'order' => 'City.name ASC',

			));



			Cache::delete('city_data');

			Cache::write('city_data', $CityData);



			return $CityData;



		}

	}



	public function GetAreaCacheData($CacheName) {

		$AreaData = Cache::read($CacheName);



		if (isset($AreaData) && !empty($AreaData)) {

			return $AreaData;

		} else {



			$this->Area = ClassRegistry::init('Area');



			$AreaData = $this->Area->find('all', array(

				'conditions' => array('Area.status' => 1),

				'order' => 'Area.name ASC',

			));



			Cache::delete('area_data');

			Cache::write('area_data', $AreaData);



			return $AreaData;



		}

	}



	public function GetAttributeCacheData($CacheName) {

		$AttributeData = Cache::read($CacheName);



		if (isset($AttributeData) && !empty($AttributeData)) {

			return $AttributeData;

		} else {



			$this->Attribute = ClassRegistry::init('Attribute');



			$AttributeData = $this->Attribute->find('all', array(

				'conditions' => array('Attribute.status' => 1),

				'order' => 'Attribute.name ASC',

			));



			Cache::delete('attribute_data');

			Cache::write('attribute_data', $AttributeData);



			return $AttributeData;



		}

	}



	public function GetOptionCacheData($CacheName) {

		$OptionData = Cache::read($CacheName);



		if (isset($OptionData) && !empty($OptionData)) {

			return $OptionData;

		} else {



			$this->Option = ClassRegistry::init('Option');



			$OptionData = $this->Option->find('all', array(

				'conditions' => array('Option.status' => 1),

				'order' => 'Option.name ASC',

			));



			Cache::delete('option_data');

			Cache::write('option_data', $OptionData);



			return $OptionData;



		}

	}



	public function GetOptionValueCacheData($CacheName) {

		$OptionValueData = Cache::read($CacheName);



		if (isset($OptionValueData) && !empty($OptionValueData)) {

			return $OptionValueData;

		} else {



			$this->OptionValue = ClassRegistry::init('OptionValue');



			$OptionValueData = $this->OptionValue->find('all', array(

				'conditions' => array('OptionValue.status' => 1),

				'order' => 'OptionValue.name ASC',

			));



			Cache::delete('option_value_data');

			Cache::write('option_value_data', $OptionValueData);



			return $OptionValueData;



		}

	}



	public function GetLabelCacheData($CacheName) {

		$LabelData = Cache::read($CacheName);



		if (isset($LabelData) && !empty($LabelData)) {

			return $LabelData;

		} else {



			$this->Label = ClassRegistry::init('Label');



			$LabelData = $this->Label->find('all', array(

				'conditions' => array('Label.status' => 1),

				'order' => 'Label.name ASC',

			));



			Cache::delete('label_data');

			Cache::write('label_data', $LabelData);



			return $LabelData;



		}

	}



	public function GetMessageCacheData($CacheName) {

		$MessageData = Cache::read($CacheName);



		if (isset($MessageData) && !empty($MessageData)) {

			return $MessageData;

		} else {



			$this->FlashMessage = ClassRegistry::init('FlashMessage');



			$MessageData = $this->FlashMessage->find('all', array(

				'conditions' => array('FlashMessage.status' => 1),

				'order' => 'FlashMessage.id ASC',

			));



			Cache::delete('flash_msg_data');

			Cache::write('flash_msg_data', $MessageData);



			return $MessageData;



		}

	}



	public function CropImage($filename, $width, $height, $SYS = null) {



		if (!is_file(DIR_IMAGE . $filename)) {

			$filename = 'catalog/boss_watermark.jpg';

			if (!is_file(DIR_IMAGE . $filename)) {

				return false;

			}

		}

		$return_path = '';

		$extension = pathinfo($filename, PATHINFO_EXTENSION);



		$old_image = $filename;

		$new_image = 'cache/' . utf8_substr($filename, 0, utf8_strrpos($filename, '.')) . '-' . $width . 'x' . $height . '.' . $extension;



		if (!is_file(DIR_IMAGE . $new_image) || (filectime(DIR_IMAGE . $old_image) > filectime(DIR_IMAGE . $new_image))) {

			$path = '';



			$directories = explode('/', dirname(str_replace('../', '', $new_image)));



			foreach ($directories as $directory) {

				$path = $path . '/' . $directory;



				if (!is_dir(DIR_IMAGE . $path)) {

					@mkdir(DIR_IMAGE . $path, 0777);

				}

			}



			list($width_orig, $height_orig) = getimagesize(DIR_IMAGE . $old_image);



			if ($width_orig != $width || $height_orig != $height) {



				require_once APP . 'Vendor' . DS . 'image.php';

				$image = new Image(DIR_IMAGE . $old_image);

				$image->resize($width, $height);

				$image->save(DIR_IMAGE . $new_image);

			} else {

				copy(DIR_IMAGE . $old_image, DIR_IMAGE . $new_image);

			}

		}



		if (!empty($SYS)) {

			$return_path = WWW_ROOT . 'files/' . $new_image;

		} else {

			$return_path = SITE_URL . 'files/' . $new_image;

		}



		return $return_path;

	}



	public function getSortMenuList($parent_id = 0) {

		$submenu = false;

		$class = ($parent_id == 0) ? "parent" : "child";



		$this->Menu = ClassRegistry::init('Menu');

		$MenuTree = $this->Menu->find('all', array(

			'contain' => array(),

			'fields' => array('id', 'parent_id', 'menu_name', 'positions'),

			'conditions' => array('Menu.parent_id' => $parent_id),

			'order' => 'positions ASC',

		));



		foreach ($MenuTree as $key => $row) {

			if ($row['Menu']['parent_id'] == $parent_id) {

				if ($submenu === false) {

					$submenu = true;

					print "<ul class=\"sortMenu\">\n";

				}



				print '<li class="dd-item" id="list_' . $row['Menu']['id'] . '">'

				. '<div class="dd-handle"><a data-id="' . $row['Menu']['id'] . '" data-name="' . $row['Menu']['menu_name'] . '"'

				. ' data-title="deleteMenu" data-option="deleteMenu" class="delete">'

				. '<i class="fa fa-times-circle icon red remove sign"></i></a><i class="icon reorder fa fa-reorder"></i>'

				. '<a href="' . Router::url(array('controller' => 'Menu', 'action' => 'edit', $row['Menu']['id'], 'admin' => true, 'plugin' => false)) . '" class="' . $class . '">' . $row['Menu']['menu_name'] . '</a></div>';

				$this->getSortMenuList($row['Menu']['id']);

				print "</li>\n";

			}

		}

		unset($row);



		if ($submenu === true) {

			print "</ul>\n";

		}



	}



	public function getLatAndLong($address) {



		$address = urlencode(trim($address));



		$url = "http://maps.google.com/maps/api/geocode/json?address=$address&sensor=false&region=India";



		$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, $url);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		curl_setopt($ch, CURLOPT_PROXYPORT, 3128);

		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

		$response = curl_exec($ch);

		curl_close($ch);

		$response_a = json_decode($response);

		$LatLong[] = '';

		if (isset($response_a->results[0]->geometry->location->lat) && !empty($response_a->results[0]->geometry->location->lat)) {

			$LatLong[] = $response_a->results[0]->geometry->location->lat;

		}

		$LatLong[] = '';

		if (isset($response_a->results[0]->geometry->location->lng) && !empty($response_a->results[0]->geometry->location->lng)) {

			$LatLong[] = $response_a->results[0]->geometry->location->lng;

		}



		return $LatLong;



	}



	public function GetConfigValue($key = null) {

		$this->Setting = ClassRegistry::init('Setting');



		$SettingData = $this->Setting->find('first', array(

			'conditions' => array('Setting.config_key' => $key),

			'fields' => array('config_value'),

		));



		if (isset($SettingData['Setting']['config_value'])) {

			$Data = $SettingData['Setting']['config_value'];

		} else {

			$Data = '';

		}



		return $Data;

	}



	function Send_SMS_OLD($MESSAGE = null, $MOBILE_NUMBER = null) {

		$SMS_API_USERNAME = SMS_API_USER_NAME; // "bossindia";

		$SMS_API_PASSWORD = SMS_API_PASSWORD_NAME; //"boss379";

		$SMS_API_ID = SMS_SENDER_ID; //"BOSSEL";

		$url = 'ttp://sms.nivida.in/api/sendmsg.php?';

		$MESSAGE = urldecode($MESSAGE);

		$parameters = "user=$SMS_API_USERNAME&pass=$SMS_API_PASSWORD&sender=$SMS_API_ID&phone=$MOBILE_NUMBER&text=$MESSAGE&priority=sdnd&stype=normal";



		$url = $url . $parameters;

		$url = str_replace(' ', '+', $url);

		$ch = curl_init();

		// Set the url, number of POST vars, POST data

		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

		curl_setopt($ch, CURLOPT_URL, $url);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);



		// Execute post

		$result = curl_exec($ch);



		// Close connection

		curl_close($ch);



		if (!empty($result)) {

			return true;

		} else {

			return false;

		}

	}



	function Send_SMS($MESSAGE = null, $MOBILE_NUMBER = null) {

		$SMS_API_USERNAME = "REPLACE_SMS_USERNAME";

		$SMS_API_PASSWORD = "REPLACE_SMS_PASSWORD";

		$SMS_API_ID = "REPLACE_SMS_API_ID";

		$url = 'http://cloud.smsindiahub.in/vendorsms/pushsms.aspx?';

		$parameters = "user=$SMS_API_USERNAME&password=$SMS_API_PASSWORD&msisdn=$MOBILE_NUMBER&sid=$SMS_API_ID&msg=$MESSAGE&fl=0&gwid=2";



		$url = $url . $parameters;



		$url = str_replace(' ', '+', $url);



		$ch = curl_init();

		// Set the url, number of POST vars, POST data

		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

		curl_setopt($ch, CURLOPT_URL, $url);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);



		// Execute post

		$result = curl_exec($ch);



		// Close connection

		curl_close($ch);



		/*echo $result;*/

		$finalresult = json_decode($result, true);

		if ($finalresult['ErrorMessage'] == "Success") {

			return true;

		} else {

			return false;

		}

	}



	function Send_SMS_OTP($MESSAGE = null, $MOBILE_NUMBER = null) {

		$SMS_API_USERNAME = "REPLACE_SMS_OTP_USERNAME";

		$SMS_API_PASSWORD = "REPLACE_SMS_OTP_PASSWORD";

		$SMS_API_ID = "REPLACE_SMS_OTP_API_ID";

		$url = 'http://cloud.smsindiahub.in/vendorsms/pushsms.aspx?';

		$parameters = "user=$SMS_API_USERNAME&password=$SMS_API_PASSWORD&msisdn=$MOBILE_NUMBER&sid=$SMS_API_ID&msg=$MESSAGE&fl=0&gwid=2";



		$url = $url . $parameters;

		$url = str_replace(' ', '+', $url);



		$ch = curl_init();

		// Set the url, number of POST vars, POST data

		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

		curl_setopt($ch, CURLOPT_URL, $url);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);



		// Execute post

		$result = curl_exec($ch);



		// Close connection

		curl_close($ch);



		/*echo $result;*/

		$finalresult = json_decode($result, true);

		if ($finalresult['ErrorMessage'] == "Success") {

			return true;

		} else {

			return false;

		}

	}



	public function Send_GCM($MSG = null, $Device_ID = null, $MSG_TYPE = null) {



		//echo "stry to send gcm";die;



		$GOOGLE_API_KEY = "REPLACE_GOOGLE_API_KEY"; // Place your Google API Key



		/* Getting Devices */

		$gcmRegIds = array(0 => $Device_ID);

		// $getdevices = $this->_model->getdevices();



		/* End of Getting Devices */



		// Message to be sent

		$message = "Test";

		$gcmmessage = array(

			'message' => $MSG,

			'Booking_Type' => $MSG_TYPE,

		);

		// Set POST variables

		$url = 'https://fcm.googleapis.com/fcm/send';



		$fields = array(

			'registration_ids' => $gcmRegIds,

			'data' => $gcmmessage,

		);



		$headers = array(

			'Authorization: key=' . $GOOGLE_API_KEY,

			'Content-Type: application/json',

		);



		// Open connection

		$ch = curl_init();



		// Set the url, number of POST vars, POST data

		curl_setopt($ch, CURLOPT_URL, $url);



		curl_setopt($ch, CURLOPT_POST, true);

		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);



		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));



		// Execute post

		$result = curl_exec($ch);



		//pr($result);die;

		// Close connection

		curl_close($ch);



		/*echo $result;*/

		$finalresult = json_decode($result, true);



		return $finalresult['success'];

	}



	function sendFCM($message = null, $id = null, $user_id = '0') {



		$url = 'https://fcm.googleapis.com/fcm/send';



		$fields = array(

			'to' => $id,

			'notification' => array('title' => 'Notification', 'body' => $message),

			'data' => array('title' => 'Notification', 'message' => $message, 'user_id' => $user_id),

		);



		$fields = json_encode($fields);



		$headers = array(

			'Authorization: key=' . GOOGLE_API_KEY,

			'Content-Type: application/json',

		);



		$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, $url);

		curl_setopt($ch, CURLOPT_POST, true);

		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);

		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);



		$result = curl_exec($ch);



		curl_close($ch);

	}



	function sendPushNotification($token, $password, $badge, $msg, $certPath, $customKVArray, $certificateType) {



		// Put your device token here (without spaces):

		$deviceToken = $token;



		// Put your private key's passphrase here:

		$passphrase = $password;



		// Put your alert message here:

		$message = $msg;



		// Put your badge here:

		$badgeNumber = intval($badge);



		// Put your certificate Type here:

		$certType = "Development";

		$certURL = 'ssl://gateway.sandbox.push.apple.com:2195';



		// by nilesh

		/*$url = 'https://gateway.sandbox.push.apple.com:2195';

	        $cert = $certPath;



	        $ch = curl_init();



	if (!defined('CURL_HTTP_VERSION_2_0')) {

	    define('CURL_HTTP_VERSION_2_0', 3);

	}

	        curl_setopt($ch, CURLOPT_URL,$url);

	        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_2_0);

	        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);

	        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

	        curl_setopt($ch, CURLOPT_HEADER, 1);

	        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json"));

	        curl_setopt($ch, CURLOPT_POST, 1);

	        curl_setopt($ch, CURLOPT_SSLCERT, $cert);

	        curl_setopt($ch, CURLOPT_SSLCERTPASSWD, "REPLACE_CERTIFICATE_PASSWORD");

	        curl_setopt($ch, CURLOPT_POSTFIELDS, '{"device_tokens": ["'.$deviceToken.'"], "aps": {"alert": "'.$message.'", "badge":5,"sound":"default"}}');



	        $curl_scraped_page = curl_exec($ch);

	        pr($curl_scraped_page);die;

*/

		/// end



		if (strcmp($certificateType, "Development") == 0) {

			$certURL = 'ssl://gateway.sandbox.push.apple.com:2195';

			//echo "<br>Certificate is of type: Development";

		} else {

			// echo "<br>Certificate is of type: Production";

			$certURL = 'ssl://gateway.push.apple.com:2195';

		}



		$ctx = stream_context_create();

		$err = null;

		$errstr = null;



		stream_context_set_option($ctx, 'ssl', 'local_cert', $certPath);

		stream_context_set_option($ctx, 'ssl', 'passphrase', $passphrase);

		// Open a connection to the APNS server

		$fp = stream_socket_client($certURL, $err, $errstr, 60, STREAM_CLIENT_CONNECT | STREAM_CLIENT_PERSISTENT, $ctx);



		if (!$fp) {

			exit("Failed to connect1: $err $errstr" . PHP_EOL);

		}

		//echo 'Connected to APNS.<br><br><br>' . PHP_EOL;



		// Create the payload body  //"badge": 2

		$body['aps'] = array(

			'alert' => $message,

			'badge' => $badgeNumber,

			'sound' => 'default',

		);



		$result = array_merge($body, $customKVArray);



		// Encode the payload as JSON

		$payload = json_encode($result);



		// Build the binary notification

		$msg = chr(0) . pack('n', 32) . pack('H*', $deviceToken) . pack('n', strlen($payload)) . $payload;

		// Send it to the server



		$result = fwrite($fp, $msg, strlen($msg));



		/*if (!$result)

			            echo '<br>Error occurred in Message delivery.' . PHP_EOL;

			        else

		*/



		// Close the connection to the server

		fclose($fp);

		return true;

	}



	function Send_APNS($body, $token) {

		// Other Form data

		// $deviceToken=$token;

		// $passphrase="REPLACE_CERTIFICATE_PASSPHRASE";

		//$badgenumber="5";

		// $alertMessage=$body;

		//  $certificateType="Development";

		//  $uploadfile  = APNS_CERTIFICATION_PATH;



		//$customKeyValueArray = [];



		/*foreach ($_POST as $key => $value) {

			    //        echo "<br>key: $key - value: $value <br>";

			            if ($this->startsWith($key, "txtKey")) {

			                $tmpCustomKey = $value;

			                $tmpCustomValue="";

			                $keyNumber = substr($key,6);

			                $keyForValue = 'txtValue'.$keyNumber;

			                if (array_key_exists($keyForValue, $_POST)) {

			                    $tmpCustomValue = $_POST[$keyForValue];

			                }

			                $customKeyValueArray[$tmpCustomKey] = $tmpCustomValue;

			            }

			        }

		*/

		// $this->sendPushNotification($deviceToken, $passphrase, $badgenumber, $alertMessage, $uploadfile, $customKeyValueArray, $certificateType);



	}



	function view_outstanding_bills($id) {

		$curl = curl_init();



		curl_setopt_array($curl, array(

			CURLOPT_PORT => TFAT_PORT,

			CURLOPT_URL => "http://" . TFAT_IP . "/api/TFATOrder/ViewOutstanding",

			CURLOPT_RETURNTRANSFER => true,

			CURLOPT_ENCODING => "",

			CURLOPT_MAXREDIRS => 10,

			CURLOPT_TIMEOUT => 30,

			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

			CURLOPT_CUSTOMREQUEST => "POST",

			CURLOPT_POSTFIELDS => "Code=" . $id,

			CURLOPT_HTTPHEADER => array(

				"cache-control: no-cache",

				"content-type: application/x-www-form-urlencoded",

			),

		));



		$response = curl_exec($curl);

		$err = curl_error($curl);



		curl_close($curl);



		if ($err) {

			echo "cURL Error #:" . $err;

		} else {

			echo $response;

		}

	}



	public function getCMS($name, $id) {

		$CacheConfigData = Cache::read($name);



		if (isset($CacheConfigData) && !empty($CacheConfigData)) {

			return $CacheConfigData;



		} else {



			$this->CMSContent = ClassRegistry::init('CMSContent');



			$cms_page = $this->CMSContent->find('first', array(

				'contain' => array(),

				'fields' => array('description'),

				'conditions' => array('CMSContent.id' => $id),

				'order',

			));



			Cache::delete($name);

			Cache::write($name, $cms_page);



			return $cms_page;



		}



	}



	public function getProduct($name) {



		$CacheConfigData = Cache::read($name);



		if (isset($CacheConfigData) && !empty($CacheConfigData)) {

			return $CacheConfigData;



		} else {



			$this->Product = ClassRegistry::init('Product');

			$product = $this->Product->find('all', array(

				'contain' => array(),

				'fields' => array(),

				'limit' => 6,

				'conditions' => array('Product.status' => 1),

				'order' => 'Product.sort_order ASC',

			));



			Cache::delete($name);

			Cache::write($name, $product);



			return $product;



		}



	}



	public function getAbout($name) {



		$CacheConfigData = Cache::read($name);



		if (isset($CacheConfigData) && !empty($CacheConfigData)) {

			return $CacheConfigData;



		} else {



			$this->InformationPage = ClassRegistry::init('InformationPage');

			$about = $this->InformationPage->find('first', array(

				'contain' => array(),

				'fields' => array(),

				'conditions' => array('InformationPage.id' => 5),



			));



			Cache::delete($name);

			Cache::write($name, $about);



			return $about;



		}



	}



}