<?php
class ImportTestController extends AppController {
	var $name = 'ImportTest';
	public $msgs = array();

	public function beforeFilter() {
		parent::beforeFilter();


	}


	public function admin_index()
	{
		$this->layout = 'admin_default_layout';
$this->Country=ClassRegistry::init('Country');

		if($this->request->is('post'))
		{
			
			require APP . 'Vendor' . DS . 'PHPExcel' . DS . 'PHPExcel.php';

			$this->excel = new PHPExcel(); 

		  	$_FILES['importfile']['name'];

		  	$savefilename = "importfile";
			$destinationfolder = "import_files/";
			$noimage = "no_file";
			
			$temp_path = $this->Email->moveFile($_FILES, key($_FILES), $savefilename, $destinationfolder, $noimage);
			
			//+++++++++++++++++++++++++++++++++++++
			
				$path=UPLOAD_PATH.$temp_path;
				
				$file_type = PHPExcel_IOFactory::identify($path);
				$objReader  = PHPExcel_IOFactory::createReader($file_type);
				$objPHPExcel = $objReader->load($path);
				$sheet_data = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);

				$i=0;
				foreach($sheet_data as $data)
				{   
			    if($i!=0)
				    {
				     $result['Country'] = array(
				                'name' => $data['A'],
				                'country_code' => $data['B'],
				                'sort_order' => $data['C'],
				                'status' => $data['D'],
				        );
				     
				     echo "<pre>";
				     print_r($result);
				     
				     
				     $this->Country->create();
				     $this->Country->save($result);
				    	
				    }

				   
				    $i++;
    
    			}
    			echo "Done";
    			die;
		}
		


	}


}

?>