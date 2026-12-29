<?php
class InquiryController extends AppController
{
    var $name = 'Inquiry';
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
			//$this->Inquiry->recursive = 0;
			$iDisplayStart = intval($this->request->data['start']);
			$iDisplayLength = intval($this->request->data['length']); 

            if (isset($this->request->data['Inquiry']['full_name']) && !empty($this->request->data['Inquiry']['full_name'])) {

                $condition[] = array('Inquiry.full_name LIKE ' => '%' . $this->request->data['Inquiry']['full_name'] . '%');
            }

			if (isset($this->request->data['Inquiry']['email']) && !empty($this->request->data['Inquiry']['email'])) {

				$condition[] = array('Inquiry.email LIKE ' => '%' . $this->request->data['Inquiry']['email'] . '%');
			}

            if (isset($this->request->data['Inquiry']['phone']) && !empty($this->request->data['Inquiry']['phone'])) {

                $condition[] = array('Inquiry.phone LIKE ' => '%' . $this->request->data['Inquiry']['phone'] . '%');
            }
            
            if (isset($this->request->data['Inquiry']['subject']) && !empty($this->request->data['Inquiry']['subject'])) {

                $condition[] = array('Inquiry.subject LIKE ' => '%' . $this->request->data['Inquiry']['subject'] . '%');
            }

			if (isset($this->request->data['Inquiry']['message']) && !empty($this->request->data['Inquiry']['message'])) {

				$condition[] = array('Inquiry.message LIKE ' => '%' . $this->request->data['Inquiry']['message'] . '%');
			}

            $this->Inquiry = ClassRegistry::init('Inquiry');
			$iTotalRecords = $this->Inquiry->find('count', array(

				'conditions' => $condition,
			));

			$page_no = 0;
			$sort_column = $this->request->data['order'][0]['column'];
			$sort_order = $this->request->data['order'][0]['dir'];
			$sort_column_array = array(

				1 => "Inquiry.id",
				2 => "Inquiry.full_name",
				3 => "Inquiry.email",
                4 => "Inquiry.phone",
                5 => "Inquiry.subject",
				6 => "Inquiry.message",
				7 => "Inquiry.created",
			);
			$sort_order_array = array(
				'asc' => " ASC",
				'desc' => " DESC",
			);
			$sort_order_condition = $sort_column_array[$sort_column] . $sort_order_array[$sort_order];
			if ($iDisplayStart != 0) {
				$page_no = ($iDisplayStart / $iDisplayLength) + 1;
			}

			$this->Session->write('Inquiry_conditions',$condition);
			$this->Session->write('Inquiry_sort_order',$sort_order_condition);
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
			$data = $this->paginate('Inquiry');

			if($page_no==0 || $page_no==1)
			{
			$page_no=0;
			$s_n=$page_no*$iDisplayLength;
			}else{
			$s_n=($page_no-1)*$iDisplayLength;	
			}
			foreach ($data as $key => $result) {
				$id = ($key + 1)+$s_n; 
				$records["data"][] = array(
					'<input type="checkbox" name="data[data_id][]" value="' . $result['Inquiry']['id'] . '"class="checkboxes"/>',
					$id,
                    $result['Inquiry']['full_name'],
					$result['Inquiry']['email'],
                    $result['Inquiry']['phone'],
                    $result['Inquiry']['subject'],
					$result['Inquiry']['message'],
					date('d-m-Y',strtotime($result['Inquiry']['created'])),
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
                    //pr($Id); die;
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
       
        if ($this->request->is('post')) { 
             
                $this->Inquiry = ClassRegistry::init('Inquiry');
                $this->Inquiry->create();
                if ($this->Inquiry->save($this->request->data)) {

                    
                     $nomination_id = $this->Inquiry->GetLastInsertId();
                    
                    $logoName = $this->General->GetConfigValue('config_logo');
                    $logo =SITE_URL.'files/'.$logoName;


                    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

                    <div style="height:100%;width:100%;" align="center">
                      <div style="width:644px; padding:0px; text-align:left; height:auto; min-height:100px; border:3px dotted #973822; border-radius:5px;background-repeat: repeat;">

                        <div align="center" style="text-align:center;padding: 15px 30px;background:#eee;"><a href="[URL]"><img src="[LOGO]"></a> </div>
                        <center style="color:#973822; font-size: 22px"><strong>Inquiry Form</strong></center>

                        <div style="background:#fff; height:auto; padding:20px 10px;color:#43494e; font-size:13px;font-family: Verdana, sans-serif;font-weight:400;"><div style="width=100%;font-size: 14px;color:#43494e;text-align:justify;line-height: 1.5;padding:0 10px;">
                             <p><b>Name :</b> [NAME]</p>
                             <p><b>Email  :</b> [EMAIL]</p>
                             <p><b>Phone  :</b> [PHONE]</p>
                             <p><b>Subject  :</b> [SUBJECT]</p>
                             <p><b>Message :</b> [MESSAGE]</p>
                         </div>
                       </div>
                      </div>       
                      </div>
                    </div>';
                    
                       
                     $body = str_replace(
                        array('[LOGO]', '[URL]','[NAME]','[EMAIL]','[PHONE]','[SUBJECT]','[MESSAGE]'),

                    array($logo ,SITE_URL ,
                     $this->request->data['Inquiry']['full_name'],
                     $this->request->data['Inquiry']['email'], 
                     $this->request->data['Inquiry']['phone'], 
                     $this->request->data['Inquiry']['subject'], 
                     $this->request->data['Inquiry']['message'], 
                     ),  
                      $html);
                      
                     //echo $body; die;
                    
                    $to = $this->request->data['Inquiry']['email'];

                    $subject = 'Inquiry Us Form - '. ucwords($this->request->data['Inquiry']['full_name']);
                    require(APP . 'Vendor' . DS . 'PhpMailer' . DS . 'class.phpmailer.php');
                    $mail = new PHPMailer();
                     $mail->IsMail();
                     $mail->SMTPDebug  = 0;
                     $mail->SMTPAuth = true; 
                     $mail->SMTPSecure = "ssl"; 
                     $mail->Host       = SMTP_HOST;  
                     $mail->Port       = PORT;  
                     $mail->Username   = SMTP_USER; 
                     $mail->Password   = SMTP_PASSWORD; 

                     $mail->SetFrom(PRIMARY_EMAIL_ACCOUNT, ACCOUNT_EMAIL_NAME);

                     $mail->AddReplyTo(PRIMARY_EMAIL_ACCOUNT, ACCOUNT_EMAIL_NAME);

                     $mail->Subject = $subject;

                    // $mail->AltBody = $body; // optional, message out and test

                     $mail->MsgHTML($body);
                     
                     //$mail->AddBCC('himani@nividaweb.com', ACCOUNT_EMAIL_NAME);
                     
                     $each_emails = explode(',' , $this->General->GetConfigValue('config_company_email'));
                     foreach($each_emails as $email_key){
                         $mail->AddAddress($email_key, ACCOUNT_EMAIL_NAME);
                     }

                     $mail->Send(); 
                    $this->Session->write('Inquiry.name',$this->request->data['Inquiry']['full_name']);
                    //$this->Session->setFlash('Form Submitted Successfully!', 'message_good_front');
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
        $this->Inquiry = ClassRegistry::init('Inquiry');
        if (empty($Session_data)) {
            $this->Session->setFlash('Please login', 'message_bad');
            $this->redirect(array(
                'controller' => 'User',
                'action' => 'login'
            ));
        }
        require(APP . 'Vendor' . DS . 'Export' . DS . 'excel_xml.php');
        $xls           = new Excel_XML('UTF-8', false, "Business Enquiry");
        $report_column = array(
            'Sr No.',
            'Name',
            'Email ID',
            'Phone Number',
            'Subject',
            'Message',
            'Date & Time'
        );
        $report_row[0] = $report_column;
        $data          = $this->Inquiry->find('all', array(
            'contain' => array(),
            'order' => 'Inquiry.id DESC'
        ));
        if (count($data) > 0) {
            $i = 1;
            foreach ($data as $temp_data) {
                $report_row[] = array(
                    $i,
                    $temp_data['Inquiry']['full_name'],
                    $temp_data['Inquiry']['email'],
                    $temp_data['Inquiry']['phone'],
                    $temp_data['Inquiry']['subject'],
                    $temp_data['Inquiry']['message'],
                    date('d-m-Y h:i A', strtotime($temp_data['Inquiry']['created']))
                );
                $i++;
            }
        }
        $xls->addArray($report_row);
        $xls->generateXML("Inquiry_" . date('d-m-Y'));
        die;
    }
    public function thank_you()
    {
        $this->layout  = 'front_child_layout';
        $front_session = $this->Session->read('Inquiry.name');
        $html          = "<p>Dear " . $front_session . "</p><p>Thank you for your time and Contacting us. We will get back to you soon.</p>";
        $this->set('html', $html);

        $meta_title = 'THANK YOU | Sachin Plastic';
        $this->set(compact('meta_title'));
    }
}