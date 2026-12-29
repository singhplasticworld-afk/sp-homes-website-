<?php
class ExportTestController extends AppController {
	var $name = 'ExportTest';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();


	}

		public function admin_index()
		{
			$this->Country=ClassRegistry::init('Country');

				$result=$this->Country->find('all',array(
				'contain' => array(),
				'fields' =>	array(),
				'conditions' => array(),
				));
			
			$data=$result;

			require APP . 'Vendor' . DS . 'Export' . DS . 'excel_xml.php';
		
				$xls = new Excel_XML('UTF-8', false, "Country Export");

				$report_column = array('Sr No.', 'Country Name', 'Country Code', 'Sort Order', 'Status', 'Created', 'Modified');
				$report_row[0] = $report_column;

				if (count($data) > 0) {
					$i = 1;
					foreach ($data as $temp_data) {

						$report_row[] = array(
							$i,
							$temp_data['Country']['name'],
							$temp_data['Country']['country_code'],
							$temp_data['Country']['sort_order'],
							$temp_data['Country']['status'],
							date('d-m-Y', strtotime($temp_data['Country']['created'])),
							date('d-m-Y', strtotime($temp_data['Country']['modified'])),
						);
						$i++;
					}
				}

				$xls->addArray($report_row);
				$xls->generateXML("Country_export_" . date('d-m-Y'));
				die;

		}


}

?>
