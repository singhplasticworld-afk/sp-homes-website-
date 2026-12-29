<?php
/**
 * Created by JetBrains PhpStorm.
 * User: proses
 * Date: 1/1/14
 * Time: 7:44 PM
 * To change this template use File | Settings | File Templates.
 */
class GeneralHelper extends AppHelper {
	public $helpers = array('Session');


	public function GetMenuProduct()
	{
		$this->Product = ClassRegistry::init('Product');
		$product_list = $this->Product->find('all',array(
				'contain' => array(),
				'conditions' => array('Product.status' =>1),
				'order' => 'Product.sort_order ASC',
		));
		return $product_list;
	}

	public function GetHomeSlider()
	{
		$this->Slider = ClassRegistry::init('Slider');
		$slider = $this->Slider->find('all',array(
				'contain' => array('SliderImage' => 'slider_sort_order ASC'),
				'conditions' => array('Slider.status' =>1),
				'order' => 'Slider.sort_order ASC',
		));
		return $slider;
	}

	public function GetOurCategory()
	{
		$this->Category = ClassRegistry::init('Category');
		$ourcategory = $this->Category->find('all',array(
				'contain' => array(),
				'conditions' => array('Category.status' =>1),
				'order' => 'Category.sort_order ASC',
		));
		return $ourcategory;
	}

	public function GetCompletedProject()
	{
	    $this->Category = ClassRegistry::init('Category');
	    $completeProject = $this->Category->find('all',array(
	            'contain' => array('SubCategory' => array(
	            						'conditions' => array('SubCategory.display_home' => 1,'SubCategory.status' => 1,'SubCategory.child_category_id' => 2),
	            							'order' => 'sort_order ASC',

	            						'Product' => array(
	            							'conditions' => array('Product.show_home_page_pro' => 1,'Product.status' => 1),
	            							'order' => 'sort_order ASC',
	            						),
	            )),
	        'conditions' => array('Category.status' => 1,'Category.display_home' => 1),
	        'order' => 'Category.sort_order ASC',
	    ));
	    return $completeProject;
	}

	public function GetOngoingProject()
	{
	    $this->Category = ClassRegistry::init('Category');
	    $ongoingProject = $this->Category->find('all',array(
	            'contain' => array('SubCategory' => array(
	            						'conditions' => array('SubCategory.display_home' => 1,'SubCategory.status' => 1,'SubCategory.child_category_id' => 1),
	            							'order' => 'sort_order ASC',

	            						'Product' => array(
	            							'conditions' => array('Product.show_home_page_pro' => 1,'Product.status' => 1),
	            							'order' => 'sort_order ASC',
	            							'PlanFloor' => array(
	            								'order' => 'plan_sort_order ASC',
	            							),
	            						),
	            )),
	        'conditions' => array('Category.status' => 1,'Category.display_home' => 1),
	        'order' => 'Category.sort_order ASC',
	    ));
	    return $ongoingProject;
	}

	public function GetFooterData() {

		$footer = Cache::read('footer_area');

		if (isset($footer) && !empty($footer)) {
			return $footer;
		} else {
			$this->FooterBlock = ClassRegistry::init('FooterBlock');

			$FooterData = $this->FooterBlock->find('first', array(
				'contain' => array(),
				'conditions' => array('FooterBlock.id' => '1'),
			));
			Cache::delete('footer_area');
			Cache::write('footer_area', $FooterData);
			return $FooterData;
		}
	}
	
	public function GetHomePainting()
	{
		$this->Gallery=ClassRegistry::init('Gallery');
		$this->GalleryType=ClassRegistry::init('GalleryType');
		$this->GalleryImage=ClassRegistry::init('GalleryImage');

		$home_gallery = $this->Gallery->GalleryType->find('all',array(
            'contain'=>array('Gallery'=>array('conditions'=> array('Gallery.show_home_page_pro' => 1),'GalleryImage' => 'image_sort_order ASC')),
            'order' => 'GalleryType.sort_order ASC',
            'conditions' => array('GalleryType.status' => 1)
        ));
       return $home_gallery;
	}

	public function GetCategoryName($id)
	{
		$this->Category=ClassRegistry::init('Category');

		$category_name = $this->Category->find('first',array(
			'contain' => array(),
			'conditions' => array('Category.id' => $id),
			'fields' => array('name')
		));
		return $category_name['Category']['name'];
	}
	public function GetHomePageSection()
	{
		$this->HomePageSection=ClassRegistry::init('HomePageSection');

		$home_page_section=$this->HomePageSection->find('all',array(
		'contain' => array(),
		'conditions'=>array('HomePageSection.status'=>1),
		'order' => 'HomePageSection.sort_order ASC'
		));
		return $home_page_section;
	}

	public function GetHomeProduct()
	{
		$this->Product=ClassRegistry::init('Product');
		$this->Category=ClassRegistry::init('Category');
		$this->SubCategory=ClassRegistry::init('SubCategory');

		$home_product=$this->Category->find('all',array(
		'contain' => array('SubCategory'=>array('sort_order ASC','Product'=> 'sort_order ASC')),
		'order'=> 'Category.sort_order ASC',
		));
		return $home_product;
	}
	
	public function GetFileTime($path)
	{
		return filemtime(ASSETS_DOCUMENT_ROOT.$path);

	}

	public function GetCities()
	{		
			$this->City=ClassRegistry::init('City');

			$city=$this->City->find('list',array(
			'contain' => array(),
			'fields' =>	array('name','name'),
			'order' => 'City.name ASC',
			'conditions'=>array('City.status'=>1),
			));
						
			return $city;
					
	}

		public function GetServicesForm()
	{		
			$this->Service=ClassRegistry::init('Service');

			$service=$this->Service->find('list',array(
			'contain' => array(),
			'fields' =>	array('title','title'),
			'order' => 'Service.title ASC',
			'conditions'=>array('Service.status'=>1),
			));
			
						
			return $service;
					
	}


	public function GetSideBarServices()
	{		
			$this->Service=ClassRegistry::init('Service');

			$service=$this->Service->find('all',array(
			'contain' => array(),
			'fields' =>	array('id','seo_keyword','title'),
			'order' => 'Service.id ASC',
			'conditions'=>array('Service.status'=>1),
			'limit' =>20,
			));
			
			$service=Set::extract('/Service/.',$service);
			return $service;
					
	}
	public function GetRightSideBarServices()
	{		
			$this->Service=ClassRegistry::init('Service');

			$service=$this->Service->find('all',array(
			'contain' => array(),
			'fields' =>	array('id','seo_keyword','title','icon_image','icon_title'),
			'order' => 'Service.id ASC',
			'conditions'=>array('Service.status'=>1),
			'limit' =>20,
			));
			
			$service=Set::extract('/Service/.',$service);
			return $service;
					
	}


	public function GetInformationPageUrl($id)
	{		
			$this->InformationPage=ClassRegistry::init('InformationPage');

			$url_information_page=$this->InformationPage->find('first',array(
			'contain' => array(),
			'fields' =>	array('id','seo_keyword'),
			'conditions' => array('InformationPage.id'=>$id),
			'order' => 'InformationPage.id DESC',
			));
			
			return Router::url(array('controller' => 'InformationPage', 'action' => 'page', $url_information_page['InformationPage']['seo_keyword'], 'admin' => false, 'plugin' => false));
					
	}

	public function MeetingType($meeting_type_id='')
	{	
		$meeting_type[1]="Interested";
		$meeting_type[2]="Not Interested";
		$meeting_type[3]="Appointed";

		
		return $meeting_type[$meeting_type_id];
	}

public function GetMeetingType()
{
		$meeting_type[1]="Interested";
		$meeting_type[2]="Not Interested";
		$meeting_type[3]="Appointed";
		return $meeting_type;

}


public function GetEmployeeById($emp_id)
{		

		$this->User=ClassRegistry::init('User');	

		$this->User->virtualFields = array('fullname' => 'CONCAT(`User.firstname`, " ", `User.lastname`)');
		
		$name=$this->User->find('first',array(
		'contain' => array(),
		'fields' =>	array('User.fullname'),
		'conditions' => array('User.id'=>$emp_id),
		));
 
		return $name['User']['fullname'];
	
}



public function getMonth()
{
	$month=array(''=>'Select Month','01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun','07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec');

	return $month;
}

public function getYear()
{
	$year['']='Select Year';

for ($i=2018; $i <= date('Y'); $i++) { 
	
	$year[$i]= $i;

}

	return $year;
}

	public function Status() {

		$this->StatusArray = array('' => 'Please Select', '1' => 'Active', '0' => 'Inactive');

		return $this->StatusArray;

	}

	public function CMSContent($id)
	{		
		$this->CMSContent=ClassRegistry::init('CMSContent');
	
			$result=$this->CMSContent->find('first',array(
			'contain' => array(),
			'fields' =>	array(),
			'conditions' => array('CMSContent.id'=>$id),
			));

			return $result['CMSContent'];
		
	}

	public function AnalitycsCode() {

		$code = Cache::read('google_analitics');

		if (isset($code) && !empty($code)) {
			return $code;
		} else {
			$this->GoogleAnalytic = ClassRegistry::init('GoogleAnalytic');
			$get_code = $this->GoogleAnalytic->find('first', array(
				'conditions' => array(),
			));
		}

		Cache::delete('google_analitics');
		Cache::write('google_analitics', $get_code['GoogleAnalytic']['code']);
		return $get_code['GoogleAnalytic']['code'];

	}

	public function GetPriceRange($args = null) {
		$str = explode('&', $args);
		foreach ($str as $key => $parameter) {
			if (strpos($parameter, 'room_price_range') !== false) {
				$range = explode('=', $str[$key]);
				$range = explode('-', $range[1]);
			}
		}
		return $range;
	}

	public function GetFeesRange($args = null) {
		$str = explode('&', $args);
		foreach ($str as $key => $parameter) {
			if (strpos($parameter, 'fees_range') !== false) {
				$range = explode('=', $str[$key]);
				$range = explode('-', $range[1]);
			}
		}
		return $range;
	}

	public function AddLocation($args = null) {
		$str = explode('&', $args);
		$range = '';
		foreach ($str as $key => $parameter) {
			if (strpos($parameter, 'location') !== false) {
				$range = $str[$key];
			}
		}
		return $range;
	}

	public function RoomTypeFilter($args = null, $id = null) {
		$final_string = array();
		$str = explode('=', $args);
		$final_string = explode(',', $str[1]);
		$final_string_temp = explode(',', $str[1]);
		$str_new = implode(',', $final_string);
		if (in_array($id, $final_string_temp)) {
			$multiple_type = 'room_type=' . $str_new;
		} else {
			$multiple_type = 'room_type=' . $str_new . ',' . $id;
		}
		return $multiple_type;
	}

	public function DaysOfWeek($args = null, $day = null) {
		$str = explode('&', $args);
		$array_index_doctor_availability = $this->array_search_partial($str, 'doctor_availability');
		if ($array_index_doctor_availability != '') {
			$doctor_availability = explode('=', $str[$array_index_doctor_availability]);
			$doctor_availability[1] = $day;
			$doctor_availability_new = implode('=', $doctor_availability);
			$str[$array_index_doctor_availability] = $doctor_availability_new;
			$NewUrl = implode('&', $str);
		} else {
			array_push($str, 'doctor_availability=' . $day);
			$NewUrl = implode('&', $str);
		}
		echo "search?{$NewUrl}";
	}

	public function addhttp($url) {
		if (false === strpos($url, '://')) {
			$url = 'http://' . $url;
		}
		return $url;
	}

	public function GetHospital($DoctorToHospital = null) {

		# get a list of sort columns and their data to pass to array_multisort
		$sort = array();
		foreach ($DoctorToHospital as $k => $v) {
			$sort['name'][$k] = $v['Hospital']['name'];
		}
		array_multisort($sort['name'], SORT_ASC, $DoctorToHospital);
		$str = "<option value='0'>Select Hospital</option>";
		foreach ($DoctorToHospital as $Hospital) {
			$str .= "<option value=" . $Hospital['hospital_id'] . ">" . $Hospital['Hospital']['name'] . "</option>";
		}
		echo $str;
	}

	public function GetDayName($day = null) {
		$day_array = array('1' => 'Mon', '2' => 'Tue', '3' => 'Wed', '4' => 'Thu', '5' => 'Fri', '6' => 'Sat', '7' => 'Sun');
		echo $day_array[$day];
	}

	public function GetTime($StartTime = null, $EndTime = null) {
		$StartTime = date('h:i A', strtotime($StartTime));
		$EndTime = date('h:i A', strtotime($EndTime));

		echo $StartTime . ' To ' . $EndTime;
	}

	public function GetDob() {
		$day = "<option value='0' selected='selected'>Day</option>";
		$month = "<option value='0' selected='selected'>Month</option>
                <option value='1'>JAN</option>
                <option value='2'>FEB</option>
                <option value='3'>MAR</option>
                <option value='4'>APR</option>
                <option value='5'>MAY</option>
                <option value='6'>JUN</option>
                <option value='7'>JUL</option>
                <option value='8'>AUG</option>
                <option value='9'>SEP</option>
                <option value='10'>OCT</option>
                <option value='11'>NOV</option>
                <option value='12'>DEC</option>";
		$year = "<option value='0' selected='selected'>Year</option>";
		for ($i = 1; $i <= 31; $i++) {
			$day .= "<option value='" . $i . "'>$i</option>";
		}
		for ($i = date('Y'); $i >= 1900; $i--) {
			$year .= "<option value='" . $i . "'>$i</option>";
		}
		return "<li class='form-line'>
                    <label class='form-label-left'>
                        <span class='form-required'>*</span> Date Of Birth :
                    </label>
                    <div class='form-input'>
                        <select name='data[User][day]' id='UserDay' class='input-xlarge country-code'>" . $day . "</select>
                    </div>
                    <div class='form-input'>
                        <select name='data[User][month]' id='UserDay' class='input-xlarge country-code'>" . $month . "</select>
                    </div>
                    <div class='form-input'>
                        <select name='data[User][year]' id='UserDay' class='input-xlarge country-code'>" . $year . "</select>
                    </div>
                </li>";
	}

	public function return_array_of_numbers($howmany) {
		$total[] = array();
		for ($i = 0; $i <= $howmany; $i++) {
			$total[$i] = $i;
		}
		return $total;
	}

	public function return_array_days() {
		$total[] = array();
		$total[0] = 'Day';
		for ($i = 1; $i <= 31; $i++) {
			$total[$i] = $i;
		}
		return $total;
	}

	public function return_array_year() {
		$total[] = array();
		$total[0] = 'Year';
		for ($i = date('Y'); $i >= 1900; $i--) {
			$total[$i] = $i;
		}
		return $total;
	}

	public function array_search_partial($arr, $keyword) {
		foreach ($arr as $index => $string) {
			if (strpos($string, $keyword) !== FALSE) {
				return $index;
			}

		}
	}

	public function first_letter_capitalized($text = null) {
		// $result = '';
		// $sentence_text = ucwords(strtolower($text));
		// $result = preg_replace('#[.-][a-z]#e', 'strtoupper(\'$0\')', $sentence_text);

		$result = ucfirst($text);
		return $result;
	}

	public function GetRolName($id = null) {
		$role_name = 'Registered User';
		if ($id != null && $id != 0) {
			$role_array = array('1' => 'Administrator', '2' => 'Moderator', '3' => 'Club Member',
				'4' => 'Registered User');
			$role_name = $role_array[$id];
		}
		return $role_name;
	}

	public function Print_Label($key = null) {
		if ($key != null) {
			return $this->Session->read("Form_label.{$key}.KEY_ALIAS");
		} else {
			return 'Label';
		}
		return 'Label';
	}

	public function Print_Tooltip($key = null) {
		if ($key != null) {
			return $this->Session->read("Form_label.{$key}.TOOL_TIP");
		} else {
			return 'Label';
		}
		return 'Label';
	}

	/**
	 * Core::getShortDate()
	 *
	 * @return
	 */
	public function getShortDate() {
		$arr = array(
			'%m-%d-%Y' => '12-21-2015 (MM-DD-YYYY)',
			'%e-%m-%Y' => '21-12-2015 (D-MM-YYYY)',
			'%m-%e-%y' => '12-21-15 (MM-D-YY)',
			'%e-%m-%y' => '21-12-15 (D-MM-YY)',
			'%b %d %Y' => 'Dec 21 2015',
		);
		return $arr;
	}

	/**
	 * Core::getLongDate()
	 *
	 * @return
	 */
	public function getLongDate() {
		$arr = array(
			'%B %d, %Y' => 'December 21, 2015',
			'%d %B %Y %H:%M' => '21 December 2015 19:00',
			'%B %d, %Y %I:%M %p' => 'December 21, 2015 4:00 am',
			'%A %d %B, %Y' => 'Monday 21 December, 2015',
			'%A %d %B, %Y %H:%M' => 'Monday 21 December 2015 07:00',
			'%a %d, %B' => 'Mon. 12, December',
		);

		return $arr;
	}

	/**
	 * Core::getTimezones()
	 *
	 * @return
	 */
	public function getTimezones() {
		$data = '';
		$tzone = DateTimeZone::listIdentifiers();

		$data .= '<select name="data[Configuration][DTZ]" class="form-control select2me">';
		foreach ($tzone as $zone) {
			$selected = ($zone == $this->dtz) ? ' selected="selected"' : '';
			$data .= '<option value="' . $zone . '"' . $selected . '>' . $zone . '</option>';
		}
		$data .= '</select>';
		return $data;
	}

	public function WeekList() {
		$arr = array(
			'1' => 'Monday',
			'2' => 'Tuesday',
			'3' => 'Wednesday',
			'4' => 'Thursday',
			'5' => 'Friday',
			'6' => 'Saturday',
			'7' => 'Sunday',
		);

		return $arr;
	}

	public static function timeAgo($datetime, $full = false) {
		$now = new DateTime;
		$ago = new DateTime($datetime);
		$diff = $now->diff($ago);
		$diff->w = floor($diff->d / 7);
		$diff->d -= $diff->w * 7;

		$string = array(
			'y' => 'Year ago',
			'm' => 'Month ago',
			'w' => 'Week ago',
			'd' => 'Day ago',
			'h' => 'Hour ago',
			'i' => 'Minute ago',
			's' => 'Second ago',
		);

		foreach ($string as $k => &$v) {
			if ($diff->$k) {
				$v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? ' ' : '');
			} else {
				unset($string[$k]);
			}
		}

		if (!$full) {
			$string = array_slice($string, 0, 1);
		}

		return $string ? implode(', ', $string) . '' : 'just now';

	}

	public function shortens_string_by_words($str, $number) {
		$array_str = explode(" ", $str);
		if (isset($array_str[$number])) {
			return implode(" ", array_slice($array_str, 0, $number));
		}
		return $str;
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

	public function GetBackendEmail($key = null) {
		$this->BackendEmail = ClassRegistry::init('BackendEmail');

		$BackendEmailData = $this->BackendEmail->find('first', array(
			'conditions' => array('BackendEmail.config_email_type' => $key),
			'fields' => array('config_email'),
		));

		return $BackendEmailData['BackendEmail']['config_email'];
	}

	public function check_parent_category($parent_category_id = null, $child_name = null) {
		$this->Category = ClassRegistry::init('Category');

		$category_path = $child_name;
		if ($parent_category_id != null) {
			$category_data = $this->Category->find('first', array(
				'contain' => array(),
				'fields' => array('Category.name'),
				'conditions' => array('Category.status' => 1, 'Category.id' => $parent_category_id),
			));

			if (!empty($category_data)) {
				$category_path = $category_data['Category']['name'] . "&nbsp;&nbsp;&gt;&nbsp;&nbsp;" . $category_path;
				if (isset($category_data['Parent']['name'])) {
					$category_path = $this->check_parent_category($category_data['Parent']['id'], $category_path);
				}
			}
		}
		return $category_path;
	}

	public function CropImage($filename, $width, $height, $SYS = null) {

		if (!is_file(DIR_IMAGE . $filename)) {
			$filename = NO_IMAGE;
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

	public function GetFooterValue() {
		$FooterData = Cache::read('footer_data');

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

	public function GetMenuList($parent_id = 0) {

            $menu_list = array();
            $menu_html = '';
            
            if (empty($menu_html)) {
            $this->Menu = ClassRegistry::init('Menu');
            $menu_list = $this->Menu->find('all', array(
            'contain' => array(),
            'fields' => array('id','menu_name', 'content_type', 'content_link', 'content_target', 'link_target', 'positions'),
            'conditions' => array('Menu.status' => 1),
            'order' => 'positions ASC',
            ));
            //pr($menu_list); die;
            if (!empty($menu_list)) {
            $menu_html .= '<ul>';

            foreach ($menu_list as $menu) {

                $count_menu_child = $this->GetCheckMenuHover($menu['Menu']['id']); 
                    /*if($count_menu_child > 0)
                    {
                        $li_class = 'menu__dropdown';
                    }
                    else
                    {
                        $li_class = '';
                    }*/
                    
                    if($menu['Menu']['content_type'] == 2)
                    {
                        $count_menu_child = $this->GetCheckMenuHovertwo();
                        if($count_menu_child > 0)
                        {
                            $li_class = 'menu__dropdown';
                        }
                    else
                        {
                            $li_class = '';
                        }
                    }
                
                if ($menu['Menu']['content_type'] == 0)
                {
                    $url = '#';
                    $link = $this->GetMenuSlug($menu['Menu']['content_link']);
                    if (!empty($link)) {
                    $url = Router::url(array('controller' => 'InformationPage', 'action' => 'page', $link['InformationPage']['seo_keyword'], 'admin' => false, 'plugin' => false));
                    }
                    
                    // menuactive
                    $menu_html .='<li>';
                    $menu_html .=$menu['Menu']['menu_name'];
                    $menu_html .= $this->GetMenuListRecursive($menu['Menu']['id']);
                    $menu_html .= '</li>';
                
                }
                elseif ($menu['Menu']['content_type'] == 1) 
                {
                
                    $menu_html .='<li>';
                    /*if($menu['Menu']['menu_name']=="Feature"){
                    
                        $menu_html .='Features';
                        }elseif($menu['Menu']['menu_name']=="Client"){
                        $menu_html .='Clients';
                        }else{
                            
                    $menu_html .= $menu['Menu']['menu_name'];
                    }*/
                    $menu_html .= $this->GetMenuListRecursive($menu['Menu']['id']);
                    $menu_html .= '</li>';
                }
                else if($menu['Menu']['content_type'] == 2) 
                {
                    $menu_html .='<li class="'.$li_class.'" onclick="void(0)">'.$menu['Menu']['menu_name'];
                    $menu_html .= $this->GetCategory();
                    $menu_html .='</li>';
                }  
            
            }

            $menu_html .= '</ul>';
            }
        }
        return $menu_html;
    }



	public function GetMenuListRecursive($parent_id) {

		$menu_list = array();
		$menu_html = '';
		$this->Menu = ClassRegistry::init('Menu');
		$menu_list = $this->Menu->find('all', array(
			'contain' => array(),
			'fields' => array('id', 'parent_id', 'menu_name', 'content_type', 'content_link', 'content_target', 'link_target', 'positions'),
			'conditions' => array('Menu.status' => 1, 'Menu.parent_id' => $parent_id),
			'order' => 'positions ASC',
		));

		if (!empty($menu_list)) {

			$menu_html .= '<ul>';

			foreach ($menu_list as $menu) {
				if ($menu['Menu']['content_type'] == 0) {
					$url = '#';
					$link = $this->GetMenuSlug($menu['Menu']['content_link']);
					if (!empty($link)) {
						$url = Router::url(array('controller' => 'InformationPage', 'action' => 'page', $link['InformationPage']['seo_keyword'], 'admin' => false, 'plugin' => false));
					}
					$menu_html .= '<li><a href="' . $url . '">' . $menu['Menu']['menu_name'] . '</a>';
					$menu_html .= '</li>';

				} elseif ($menu['Menu']['content_type'] == 1) {
					$menu_html .= '<li><a href="' .$menu['Menu']['content_target']. '">' . $menu['Menu']['menu_name'] . '</a>';
					$menu_html .= '</li>';
				}
			}
			$menu_html .= '</ul>';
		}

		return $menu_html;
	}
	
	public function GetCategory()
    {
        $menu_list = array();
        $menu_html = '';
            $this->Category = ClassRegistry::init('Category');
            $menu_list = $this->Category->find('all', array(
                'contain' => array(),
                'conditions' => array('Category.status' => 1),
            ));
    
            if(!empty($menu_list)) {
                $menu_html .= '<ul>';
                foreach($menu_list as $menu) { /*pr($menu); die;*/
                   $menu_html .= '<li><a class="menu__dropdown-btn">'.$menu['Category']['name'].'</a>';
                   $menu_html .= $this->GetProduct($menu['Category']['id']);       
                   $menu_html .= '</li>';
                    
                }
                $menu_html .= '</ul>';
            }

        return $menu_html;
    }
    
    public function GetProduct($category_id)
    {
        $menu_list = array();
        $menu_html = '';
            $this->Product = ClassRegistry::init('Product');
            $menu_list = $this->Product->find('all', array(
                'contain' => array(),
                'conditions' => array('Product.status' => 1,'Product.category_id'=>$category_id),
                'order' => 'Product.sort_order ASC', 
            ));
            //pr($menu_list); die;
            if(!empty($menu_list)) {
                $menu_html .= '<ul class="dropdown-sub-menu">';
                foreach($menu_list as $menu) {
                   
                    $menu_html .= '<li><a href="'.Router::url(array('controller' => 'Product','action' => 'index',$menu['Product']['seo_url'],)).'" >'.$menu['Product']['name'].'</a>';  
                    $menu_html .= '</li>';
                }
                $menu_html .= '</ul>';
            }

        return $menu_html;
    }
    
    public function GetMenuSlug($page_id = null) {
		$this->InformationPage = ClassRegistry::init('InformationPage');
		$menu_list = $this->InformationPage->find('first', array(
			'contain' => array(),
			'fields' => array('id', 'seo_keyword'),
			'conditions' => array('InformationPage.status' => 1,'InformationPage.id'=>$page_id),
		));
		return $menu_list;
	}
	public function GetCheckMenuHover($parent_id = 0){ 
          $this->Menu = ClassRegistry::init('Menu');
            $menu_list = $this->Menu->find('count', array(
                'contain' => array(),                
                'conditions' => array('Menu.status' => 1, 'Menu.parent_id' => $parent_id),                
            ));

          return $menu_list;

    }
    public function GetCheckMenuHovertwo($parent_id = 0){ 
          $this->Product = ClassRegistry::init('Product');
            $menu_list = $this->Product->find('count', array(
                'contain' => array(),                
                'conditions' => array('Product.status' => 1),                
            ));

          return $menu_list;

    }

	public function GetCategoryMenu() {
		$category_menu = '';
		$CategoryData = Cache::read("category_data");

		if (empty($CategoryData)) {

			$this->Category = ClassRegistry::init('Category');
			$CategoryData = $this->Category->find('all', array(
				'contain' => array(),
				'fields' => array('Category.id', 'Category.name', 'Category.menu_name', 'Category.short_description', 'Category.image', 'Category.seo_url', 'Category.app_image', 'Category.status', 'Category.parent_id'),
				'conditions' => array('status' => '1', 'parent_id' => 0),
				'order' => 'Category.sort_order ASC',
			));
			Cache::write("category_data", $CategoryData);
		}

		if (!empty($CategoryData)) {

			$category_menu .= '<ul class="dropdown-menu">';

			foreach ($CategoryData as $key => $cat) {

				$cls = "";

				if ($this->hasChild($cat['Category']['id']) > 0) {

					$cls = "dropdown dropdown-submenu";
				}
				$category_menu .= '<li class="' . $cls . '"><a href="' . SITE_URL . 'Category/index/' . $cat['Category']['seo_url'] . '">' . $cat['Category']['menu_name'] . '</a>';

				$category_menu .= $this->GetProductMenu($cat['Category']['id']);
			}
			$category_menu .= '<div class="right b-img1" id="bimgmain"></div></ul>';
		}

		return $category_menu;
	}

	public function GetProductMenu($id = null) {
		$product_menu = '';
		$ProductData = Cache::read("productsmenu_data");
		if (empty($ProductData)) {

			$this->Product = ClassRegistry::init('Product');
			$ProductData = $this->Product->find('all', array(
				'contain' => array(),
				'fields' => array(),
				'conditions' => array('status' => '1', 'category_id' => $id),
				'order' => 'Product.sort_order ASC',
			));

//            Cache::write("productsmenu_data", $ProductData);
		}
		if (!empty($ProductData)) {

			//require(APP . 'Vendor' . DS . 'CatalogImage'. DS. 'catayns.php');
			$product_menu .= '<ul class="dropdown-menu">';

			foreach ($ProductData as $key => $pro) {
				$product_menu .= '<li><a href="' . SITE_URL . 'Product/index/' . $pro['Product']['seo_url'] . '">' . $pro['Product']['name'] . '</a></li>';
			}
			$product_menu .= '</ul>';
		}

		return $product_menu;
	}

	public function PreviousLink($title_name = 'Previous', $total_page = 0) {
		$link = '';
		if (!isset($this->request->query['page']) || ($this->request->query['page'] == 1)) {
			$link = '<span class="current">' . $title_name . '</span>';

		} elseif (isset($this->request->query['page']) && ($this->request->query['page'] == 1)) {
			$link = '<span class="current">' . $title_name . '</span>';

		} elseif (isset($this->request->query['page']) && ($this->request->query['page'] > 1)) {
			$url = '';
			$previous_page = $this->request->query['page'] - 1;
			if (isset($this->request->query) && (!empty($this->request->query))) {
				$j = 0;
				foreach ($this->request->query as $sort_key => $request_parameter) {
					if ($sort_key == 'page') {
						$url .= "?";
						if ($previous_page != 1) {
							$url .= "page=" . $previous_page . "&";
						}
					} else {
						$url .= $sort_key . "=" . $request_parameter . "&";
					}
					$j++;
				}
			} else {
				$url .= "?";
			}
			$url = rtrim($url, '&');

			$link = '<span class="current"><a href="' . $url . '">' . $title_name . '</a></span>';

		}
		return $link;
	}

	public function NextLink($title_name = 'Next', $total_page = 0) {

		$link = '';
		if (isset($this->request->query['page']) && ($this->request->query['page'] == $total_page)) {
			$link = '<span class="current">' . $title_name . '</span>';

		} elseif (isset($this->request->query['page']) && ($this->request->query['page'] < $total_page)) {
			$url = '';
			$next_page = $this->request->query['page'] + 1;
			if (isset($this->request->query) && (!empty($this->request->query))) {
				$j = 0;
				foreach ($this->request->query as $sort_key => $request_parameter) {
					if ($sort_key == 'page') {
						$url .= "?";
						if ($next_page != 1) {
							$url .= "page=" . $next_page . "&";
						}
					} else {
						$url .= $sort_key . "=" . $request_parameter . "&";
					}
					$j++;
				}
			} else {
				$url .= "?";
			}
			$url = rtrim($url, '&');

			$link = '<span class="current"><a href="' . $url . '">' . $title_name . '</a></span>';

		} elseif ($total_page > 0) {
			$url = '';
			$next_page = 2;
			if (isset($this->request->query) && (!empty($this->request->query))) {
				$j = 0;
				foreach ($this->request->query as $sort_key => $request_parameter) {
					if ($j == 0) {
						$url .= "?";
						$url .= "page=" . $next_page . "&";
					}
					$url .= $sort_key . "=" . $request_parameter . "&";

					$j++;
				}
			} else {
				$url .= "?";
			}
			$url = rtrim($url, '&');

			$link = '<span class="current"><a href="' . $url . '">' . $title_name . '</a></span>';

		}
		return $link;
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

	public function GetConfigValueArray($arrayName = array(), $name) {

		$Data = Cache::read($name);

		if (isset($Data) && !empty($Data)) {
			return $Data;
		} else {

			$this->Setting = ClassRegistry::init('Setting');
			$SettingData = $this->Setting->find('all', array(
				'conditions' => array('Setting.config_key' => $arrayName),
				'fields' => array('config_key', 'config_value'),
			));

			foreach ($SettingData as $key => $value) {

				if ($value['Setting']['config_key'] == "config_fav_icon") {
					$Data['config_fav_icon'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_company_name") {
					$Data['config_company_name'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_front_logo") {
					$Data['config_front_logo'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_company_email") {
					$Data['config_company_email'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_company_contact_no") {
					$Data['config_company_contact_no'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_buynow") {
					$Data['config_buynow'] = $value['Setting']['config_value'];
				}

				

			}
		}

		Cache::delete('configarray_data');
		Cache::write('configarray_data', $Data);

		return $Data;

	}

}