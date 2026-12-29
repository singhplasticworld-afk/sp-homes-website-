<?php
App::uses('Component', 'Controller');
class GeneralComponent extends Component {
	public $showMsg;
	public $components = array('Session');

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

}