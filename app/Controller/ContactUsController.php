<?php
class ContactUsController extends AppController
{
    var $name = 'ContactUs';
    public $msgs = array();
    public function beforeFilter()
    {
        parent::beforeFilter();
        $this->Auth->allow('thank_you');
        if (isset($this->Security) && ($this->RequestHandler->isAjax() || $this->RequestHandler->isPost())) {
            $this->Security->validatePost = false;
            $this->Security->enabled      = false;
            $this->Security->csrfCheck    = false;
        }
    }
    public function admin_index()
    {
        
        $Session_data = $this->Session->read('Auth.Admin');
		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}
		$this->layout = 'admin_default_layout';
		$condition = array();
		if ($this->request->is('ajax')) {
			$this->layout = 'ajax';
			$this->autoRender = false;
			$iDisplayStart = intval($this->request->data['start']);
			$iDisplayLength = intval($this->request->data['length']); 

          $this->ContactUs = ClassRegistry::init('ContactUs');
    		if(isset($this->request->data['ContactUs']['full_name']) && !empty($this->request->data['ContactUs']['full_name']))
            {
    			$condition[] = array('ContactUs.full_name LIKE ' => '%' . $this->request->data['ContactUs']['full_name'] . '%');
    		}
    
    		if(isset($this->request->data['ContactUs']['email']) && !empty($this->request->data['ContactUs']['email']))
            {
    			$condition[] = array('ContactUs.email LIKE ' => '%' . $this->request->data['ContactUs']['email'] . '%');
    		}
    
            if(isset($this->request->data['ContactUs']['phone']) && !empty($this->request->data['ContactUs']['phone'])){
              $condition[] = array('ContactUs.phone LIKE ' => '%' . $this->request->data['ContactUs']['phone'] . '%');
            }

			$iTotalRecords = $this->ContactUs->find('count', array(
				'conditions' => $condition,
			));

			$page_no = 0;
			$sort_column = $this->request->data['order'][0]['column'];
			$sort_order = $this->request->data['order'][0]['dir'];
			$sort_column_array = array(

				1 => "ContactUs.id",
				2 => "ContactUs.full_name",
				3 => "ContactUs.email",
				4 => "ContactUs.phone",
                5 => "ContactUs.address",
                6 => "ContactUs.message",
				7 => "ContactUs.created",
			);
			$sort_order_array = array(
				'asc' => " ASC",
				'desc' => " DESC",
			);
			$sort_order_condition = $sort_column_array[$sort_column] . $sort_order_array[$sort_order];
			if ($iDisplayStart != 0) {
				$page_no = ($iDisplayStart / $iDisplayLength) + 1;
			}

			$this->Session->write('ContactUs_conditions',$condition);
			$this->Session->write('ContactUs_sort_order',$sort_order_condition);
			$this->paginate = array(

				'contain' => array(),
				'fields' => array(),
				'conditions' => $condition,
				'page' => $page_no,
				'maxLimit' => $iTotalRecords,
				'limit' => $iDisplayLength,
				'order' => $sort_order_condition,
			);

			$iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength;
			$sEcho = intval($_REQUEST['draw']);
			$records = array();
			$records["data"] = array();
			$end = $iDisplayStart + $iDisplayLength;
			$end = $end > $iTotalRecords ? $iTotalRecords : $end;
			$data = $this->paginate('ContactUs');

			if($page_no==0 || $page_no==1)
			{
			$page_no=0;
			$s_n=$page_no*$iDisplayLength;
			}else{
			$s_n=($page_no-1)*$iDisplayLength;	
			}
			foreach ($data as $key => $result) {
			    
			    /*if(isset($result['ContactUs']['uplode_document']) && !empty($result['ContactUs']['uplode_document']))
			    {
			        $document = '<a href="'.SITE_URL.'/files/uplode_contact_document/'.$result['ContactUs']['uplode_document'].'" target="_blank">View Document</a>';
			    } else {
			        $document = "No Document";
			    }*/
			    
			    
				$id = ($key + 1)+$s_n; 
				$records["data"][] = array(
					'<input type="checkbox" name="data[data_id][]" value="' . $result['ContactUs']['id'] . '"class="checkboxes"/>',
					$id,

					$result['ContactUs']['full_name'],
					$result['ContactUs']['email'],
					$result['ContactUs']['phone'],
                    $result['ContactUs']['address'],
                    $result['ContactUs']['message'],
					date('d-m-Y',strtotime($result['ContactUs']['created'])),
					'#',
				);
			}

			if (isset($_REQUEST["customActionType"]) && $_REQUEST["customActionType"] == "group_action") {
				$records["customActionStatus"] = "OK"; // pass custom message(useful for getting status of group actions)
				$records["customActionMessage"] = "Group action successfully has been completed. Well done!"; // pass custom message(useful for getting status of group actions)
			}
			$records["draw"] = $sEcho;
			$records["recordsTotal"] = $iTotalRecords;
			$records["recordsFiltered"] = $iTotalRecords;
			echo json_encode($records);
		}
    }
    
    public function admin_multiple_delete()
    {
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
    
    public function index()
    {
        $this->layout  = 'front_child_layout';

        $this->set('meta_title',$this->General->GetConfigValue('config_contact_meta_title'));

        $this->set('meta_keyword',$this->General->GetConfigValue('config_contact_meta_keyword'));

        $this->set('meta_description',$this->General->GetConfigValue('config_contact_meta_description'));
       
        if ($this->request->is('post')) 
        { 
                     
                $this->ContactUs = ClassRegistry::init('ContactUs');
                $this->ContactUs->create();
                if ($this->ContactUs->save($this->request->data)) {
                    
                    //$logoName = $this->General->GetConfigValue('config_front_logo');
                    $logo = SITE_URL.'files/catalog/logo.png';
           

                    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

                    <div style="height:100%;width:100%;" align="center">
                      <div style="width:644px; padding:0px; text-align:left; height:auto; min-height:100px; border:3px dotted #454542; border-radius:5px;background-repeat: repeat;">

                        <div align="center" style="text-align:center;padding: 10px; background:#eee;"><a href="[URL]"><img src="[LOGO]" height="130px;"></a> </div>
                        <center style="color:#f6ab3c; font-size: 22px"><strong>Contact Us Form</strong></center>

                        <div style="background:#fff; height:auto; padding:20px 10px;color:#43494e; font-size:13px;font-family: Verdana, sans-serif;font-weight:400;"><div style="width=100%;font-size: 14px;color:#43494e;text-align:justify;line-height: 1.5;padding:0 10px;">
                             <p><b>Name :</b> [NAME]</p>
                             <p><b>Email  :</b> [EMAIL]</p>
                             <p><b>Phone :</b> [PHONE]</p>
                             <p><b>Address :</b> [ADDRESS]</p>
                             <p><b>Message :</b> [MESSAGE]</p>
                         </div>
                       </div>
                      </div>       
                      </div>
                    </div>';
                    
                       
                     $body = str_replace(
                        array('[LOGO]', '[URL]','[NAME]','[EMAIL]','[PHONE]','[ADDRESS]','[MESSAGE]'),

                    array($logo ,SITE_URL ,
                     $this->request->data['ContactUs']['full_name'],
                     $this->request->data['ContactUs']['email'],
                     $this->request->data['ContactUs']['phone'], 
                     $this->request->data['ContactUs']['address'], 
                     $this->request->data['ContactUs']['message'], 
                     ),  
                     $html);
                    
                    $to = $this->request->data['ContactUs']['email'];
                   
                    $subject = 'Contact Us Form - '. ucwords($this->request->data['ContactUs']['full_name']);
                     
                    require(APP . 'Vendor' . DS . 'PhpMailer' . DS . 'class.phpmailer.php');
                    $mail = new PHPMailer();
                    $mail->IsSMTP(); 
                    $mail->SMTPDebug  = 0;
                    $mail->SMTPAuth = true; 
                    $mail->SMTPSecure = "tls"; 
                    $mail->Host       = SMTP_HOST; 
                    $mail->Port       = PORT;  
                    $mail->Username   = SMTP_USER;
                    $mail->Password   = SMTP_PASSWORD; 
                    $mail->SetFrom(PRIMARY_EMAIL_ACCOUNT, ACCOUNT_EMAIL_NAME);
                    $mail->AddReplyTo(PRIMARY_EMAIL_ACCOUNT, ACCOUNT_EMAIL_NAME);
                    $mail->Subject = $subject;
                    $mail->MsgHTML($body);
                    //$mail->addAttachment($path.$fname);
             
                    $each_emails = explode(',' , $this->General->GetConfigValue('config_inquiry_email'));
                    foreach($each_emails as $email_key){
                        $mail->AddAddress($email_key, $this->request->data['ContactUs']['full_name']);
                    }
                     
                    $mail->Send();
                    $this->Session->write('Contact.name',$this->request->data['ContactUs']['full_name']);
                    $this->redirect(array('action' => 'thank_you'));
                }  else {
                $this->Session->setFlash('Form Not Submitted Please Try Again!', 'message_bad_front');
            }
        }
    }

    
    public function admin_export()
    {
        $this->layout    = 'front_default_layout';
        $Session_data    = $this->Session->read('Auth.Admin');
        $this->ContactUs = ClassRegistry::init('ContactUs');
        if (empty($Session_data)) {
            $this->Session->setFlash('Please login', 'message_bad');
            $this->redirect(array(
                'controller' => 'User',
                'action' => 'login'
            ));
        }
        require(APP . 'Vendor' . DS . 'Export' . DS . 'excel_xml.php');
        $xls           = new Excel_XML('UTF-8', false, "Contact Enquiry");
        $report_column = array(
            'Sr No.',
            'Name',
            'Email ID',
            'Phone',
            'Address',
            'Message',
            'Date & Time'
        );
        $report_row[0] = $report_column;
        $data          = $this->ContactUs->find('all', array(
            'contain' => array(),
            'order' => 'ContactUs.id DESC'
        ));
        if (count($data) > 0) {
            $i = 1;
            foreach ($data as $temp_data) {
                $report_row[] = array(
                    $i,
                    $temp_data['ContactUs']['full_name'],
                    $temp_data['ContactUs']['email'],
                    $temp_data['ContactUs']['phone'],
                    $temp_data['ContactUs']['address'],
                    $temp_data['ContactUs']['message'],
                    date('d-m-Y h:i A', strtotime($temp_data['ContactUs']['created']))
                );
                $i++;
            }
        }
        $xls->addArray($report_row);
        $xls->generateXML("ContactUs_" . date('d-m-Y'));
        die;
    }
    
    public function thank_you()
    {
        $this->layout  = 'front_child_layout';
        $front_session = $this->Session->read('Contact.name');
        $html          = "<h3>Dear " . $front_session . "</h3><p>Thank you for your time and Contacting us. We will get back to you soon.</p>";
        $this->set('html', $html);

        $meta_title = 'THANK YOU | Sachin Plastic';
        $this->set(compact('meta_title'));
    }
}