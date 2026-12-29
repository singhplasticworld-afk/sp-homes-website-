<?php
class UsersController extends AppController {
	var $name = 'Users';

	public function beforeFilter() {
		parent::beforeFilter();
		$this->Auth->allow('App_Register', 'App_Login', 'App_Getprofile', 'App_forgot_password', 'App_EditProfile','admin_forgot_password','admin_reset','App_GetAddressByUserId','App_editAddress');

		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';
		if (isset($this->Security) && ($this->RequestHandler->isAjax() || $this->RequestHandler->isPost())) {
			$this->Security->validatePost = false;
			$this->Security->enabled = false;
			$this->Security->csrfCheck = false;
		}
	}

public function App_editAddress()
{
	
	$this->User->id=$this->request->data['id'];
	if($this->User->save($this->request->data))
	{
		$status=true;
		$message="Address Updated Successfully!";
	}else{
		$status=false;
		$message="Opps Something Went Wrong!";
	}

	$result_array=array('status'=>$status,'message'=>$message);
	echo json_encode($result_array);
	die;
	
	
}

public function App_GetAddressByUserId()
{
		$result=$this->User->find('first',array(
		'contain' => array(),
		'fields' =>	array('User.address','User.address2','User.pincode','User.pincode2'),
		'conditions' => array('User.id'=>$this->request->data['user_id']),
		));

		if (isset($result['User'])) {
			$status=true;
			$message="Address Data Found Successfully!";
			$data=$result['User'];
		}else{
			$status=false;
			$message="Address Data Not Found Try Again!";
			$data=array();
		}

		$result_array=array('status'=>$status,'message'=>$message,'data'=>$data);
		echo json_encode($result_array);
		die;
		
	
}


public function admin_isexistmobile()
	{
		$this->layout='ajax';
		$this->autoRender=false;

		
		$result_employee=$this->User->find('count',array(
			'contain' => array(),
			'fields' =>	array(),
			'conditions' => array('User.mobile'=>$this->request->data['User']['mobile']),
			));
		
	
		if($result_employee > 0)
		{
			echo "false";
			die;
			
		}else{
			echo "true";
			die;
			
		}

	}

	public function admin_isexistmobile_edit()
	{
		$this->layout='ajax';
		$this->autoRender=false;

			$explode_data=explode('|',$this->request->data['User']['mobile']);

			$mobile=$explode_data[0];
			$employee_id=$explode_data[1];

		$result_employee=$this->Employee->User->find('count',array(
			'contain' => array(),
			'fields' =>	array(),
			'conditions' => array('User.mobile'=>$mobile,'User.id !='=>$employee_id),
			));

		
		if($result_employee > 0)
		{
			echo "false";
			die;
			
		}else{
			echo "true";
			die;
			
		}

	}

public function App_Login()
{
		$record = $this->User->find('first', array(
			'contain' => array('State','City'),
			'conditions' => array(
				'OR' => array(
					array('User.mobile' => $this->request->data['mobile']),
				),
				'User.status' => 1,
				'User.role_id' => GM_ROLE_ID,
				'User.password' => Security::hash($this->request->data['password'], null, true)),
				'recursive' => -1));

		if (isset($record['User'])) {
			$status=true;
			$message="You Have Successfully Log In";
			$data=$record;
		}else{
			$status=false;
			$message="Invalid Mobile/Password Try Again!";
			$data=(object)array();
		}


$result_array=array('status'=>$status,'message'=>$message,'data'=>$data);
echo json_encode($result_array);
die;



}

	public function admin_add() {
		$this->layout = 'admin_default_layout';

		if ($this->request->is('post')) {

			$this->request->data['User']['role_id'] = 2;
			$this->request->data['User']['username'] = $this->request->data['User']['firstname'] . time();
			$this->User->create();
			if ($this->User->save($this->request->data)) {
				$this->Session->setFlash('User Added Successfully', 'message_good');
				$this->redirect(array('controller' => 'Users', 'action' => 'index'));
			} else {
				$this->Session->setFlash('Opps Something Went Wrong Try Again!', 'message_bad');
			}

		}

	}

	public function admin_edit($id) {

		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$this->Session->setFlash('Please login', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		$this->layout = 'admin_default_layout';

		if ($this->request->is(array('post', 'put'))) {

			if (empty(trim($this->request->data['User']['password']))) {
				unset($this->request->data['User']['password']);
			}
			$id = $Session_data['id'];
			$this->User->id = $id;
			if ($this->User->save($this->request->data)) {

				$update_session = $this->User->find('first', array(
					'conditions' => array('User.id' => $id)));

				$update_session['User']['fullname'] = $update_session['User']['firstname'] . " " . $update_session['User']['lastname'];

				$_SESSION['Auth']['Admin'] = $update_session['User'];

				$this->Session->setFlash('Profile Updated Successfully', 'message_good');

				$this->redirect(array('controller' => 'Users', 'action' => 'edit', $id));

			} else {
				$this->Session->setFlash('Opps Something Went Wrong Try Again!', 'message_bad');
			}

		}

		$result = $this->User->find('first', array(
			'contain' => array(),
			'fields' => array(),
			'conditions' => array('User.id' => $id),
		));
		unset($result['User']['password']);
		$this->request->data = $result;

	}

	public function admin_index() {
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
			$this->User->recursive = 0;

			$iDisplayStart = intval($this->request->data['start']);
			$iDisplayLength = intval($this->request->data['length']);

			$condition = array();

			if (isset($this->request->data['User']['name']) && !empty($this->request->data['User']['name'])) {
				$condition[] = array('OR' => array(array('User.firstname LIKE ' => '%' . $this->request->data['User']['name'] . '%'), array('User.lastname LIKE ' => '%' . $this->request->data['User']['name'] . '%')));
			}

			if (isset($this->request->data['User']['email']) && !empty($this->request->data['User']['email'])) {
				$condition[] = array('User.email LIKE ' => '%' . $this->request->data['User']['email'] . '%');
			}

			if (isset($this->request->data['User']['mobile']) && !empty($this->request->data['User']['mobile'])) {
				$condition[] = array('User.mobile LIKE ' => '%' . $this->request->data['User']['mobile'] . '%');
			}

			if (isset($this->request->data['User']['status']) && $this->request->data['User']['status'] != '') {
				$condition[] = array('User.status' => $this->request->data['User']['status']);
			}

			$condition[] = array('role_id' => CUSTOMER_ROLE_ID);

			$iTotalRecords = $this->User->find('count', array(
				'conditions' => $condition,
			));

			$page_no = 0;
			$sort_column = $this->request->data['order'][0]['column'];
			$sort_order = $this->request->data['order'][0]['dir'];

			$sort_column_array = array(
				1 => "User.id",
				2 => "User.firstname",
				3 => "User.email",
				4 => "User.mobile",
				5 => "User.status",

			);
			$sort_order_array = array(
				'asc' => " ASC",
				'desc' => " DESC",
			);
			$sort_order_condition = $sort_column_array[$sort_column] . $sort_order_array[$sort_order];

			if ($iDisplayStart != 0) {
				$page_no = ($iDisplayStart / $iDisplayLength) + 1;
			}

			$this->paginate = array(
				'contain' => array(),
				'fields' => array('User.id', 'User.firstname', 'User.lastname', 'User.email', 'User.mobile', 'User.status'),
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
			$data = $this->paginate('User');

			foreach ($data as $key => $result) {
				// $id = ($key + 1);

				if ($result['User']['status'] == 1) {
					$staus_value_active = $result['User']['status'];
					$staus_label_active = "Active";

					$staus_value = 0;
					$staus_label = "Inactive";
				} else {
					$staus_value_active = $result['User']['status'];
					$staus_label_active = "Inactive";

					$staus_value = 1;
					$staus_label = "Active";

				}

				$records["data"][] = array(
					'<input type="checkbox" name="data[data_id][]" value="' . $result['User']['id'] . '"class="checkboxes"/>',
					$result['User']['id'],
					$result['User']['firstname'] . " " . $result['User']['lastname'],
					$result['User']['email'],
					$result['User']['mobile'],
					'<select class="form-control" id="changestatus" data-model="User" data-id="' . $result['User']['id'] . '">
                    <option value="' . $staus_value_active . '">' . $staus_label_active . '</option>
                     <option value="' . $staus_value . '">' . $staus_label . '</option>
                    </select>',
					'<a href="' . ADMIN_URL . 'Users/edit/' . $result['User']['id'] . '" class="btn default btn-xs green-stripe"><i class="fa fa-edit"></i> Edit </a></a>',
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

	public function admin_dashboard() {
		$this->layout = 'admin_default_layout';

		$Session_data = $this->Session->read('Auth.Admin');
		if (empty($Session_data)) {
			$this->Session->setFlash('Please Login First !', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

        $this->ProductInquiry = ClassRegistry::init('ProductInquiry');
		$product_inquiry = $this->ProductInquiry->find('count', array('contain' => array()));
		$this->set('product_inquiry', $product_inquiry);
		
		$this->ContactUs = ClassRegistry::init('ContactUs');
		$Contact = $this->ContactUs->find('count', array('contain' => array()));
		$this->set('Contact', $Contact);
	}

	public function admin_login() {

		// $password=Security::hash("REPLACE_EXAMPLE_PASSWORD", null, true);
		// echo $password;
		// die;

		$this->layout = 'admin_login_layout';

		$Session_data = $this->Session->read('Auth.Admin');

		if (!empty($Session_data)) {
			$this->Session->setFlash('You are Already Login !', 'message_good');
			$this->redirect(array('controller' => 'Users', 'action' => 'dashboard'));
		}

		if ($this->request->is('post')) {

			// echo Security::hash($this->request->data['User']['password'], null, true); die;
			$record = $this->User->find('first', array('conditions' => array(
				'OR' => array(
					array('User.email' => $this->request->data['User']['user_name']),
					array('User.username' => $this->request->data['User']['user_name']),
					array('User.mobile' => $this->request->data['User']['user_name']),
				),
				'User.status' => 1,
				'User.password' => Security::hash($this->request->data['User']['password'], null, true)
			),
				'recursive' => -1));

			$result_array = array();
			if (isset($record['User'])) {
				$result_array = $record['User'];
				$result_array['fullname'] = $record['User']['firstname'] . " " . $record['User']['lastname'];

			}
			if ($this->Auth->login($result_array)) {

				if (!empty($this->request->data['User']['remember_me'])) {
					setcookie(COOKIES_NAME."user_name", $this->request->data['User']["user_name"], time() + (10 * 365 * 24 * 60 * 60));
					setcookie(COOKIES_NAME."password", $this->request->data['User']["password"], time() + (10 * 365 * 24 * 60 * 60));
				} else {
					if (isset($_COOKIE[COOKIES_NAME."user_name"])) {
						setcookie(COOKIES_NAME."user_name", "");
					}
					if (isset($_COOKIE[COOKIES_NAME."password"])) {
						setcookie(COOKIES_NAME."password", "");
					}
				}

				$this->Session->setFlash('You have successfully logged in', 'message_good');
				$this->redirect(array('action' => 'dashboard'));
			} else {
				$this->Session->setFlash('Invalid username or password, try again', 'message_bad');
				$this->redirect($this->referer());
			}

		}
	}

	public function admin_editprofile($id = null) {
		$Session_data = $this->Session->read('Auth.Admin');
		if (empty($Session_data)) {
			$this->Session->setFlash('Please Login First !', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}

		$this->layout = 'admin_default_layout';
		$result = $this->User->find('first', array(
			'conditions' => array('User.id' => $id),
		));

		if ($this->request->is('post') || $this->request->is('put')) {

			if ($this->request->data['User']['password'] == "") {
				unset($this->request->data['User']['password']);

			}

			$this->User->id = $id;

			if ($this->User->Edit_Profile_Validation($this->request->data)) {
				if ($this->User->save($this->request->data)) {

					$update_session = $this->User->find('first', array(
						'conditions' => array('User.id' => $id)));
					$_SESSION['Auth']['Admin'] = $update_session['User'];
					$this->Session->setFlash('Data Updated Successfully', 'message_good');
					$this->redirect(array('action' => 'dashboard'));
				} else {
					$this->Session->setFlash('Data Are Not Updated, Try Again!', 'message_bad');
				}

			} else {

				$this->Session->setFlash('Data Are Not Updated, Try Again!', 'message_bad');

			}

		}

		unset($result['User']['password']);
		$this->request->data = $result;

	}

	public function admin_logout() {
		$this->layout = 'admin_layout';
		$this->Session->setFlash('You have successfully logout', 'message_good');
		unset($_SESSION['Auth']['Admin']);
		$this->redirect($this->Auth->logout());
	}

	public function admin_forgot_password() {
		$meta_title = 'Forgot Password @ ' . $this->General->GetConfigValue('config_company_name');
		$this->set(compact('meta_title'));

		$meta_desc = $this->General->GetConfigValue('config_company_name');
		$this->set(compact('meta_desc'));

		$meta_keywords = $this->General->GetConfigValue('config_company_name');
		$this->set(compact('meta_keywords'));

		$Session_data = $this->Session->read('Auth.Admin');
		if (!empty($Session_data)) {
			$this->Session->setFlash('Invalid User !', 'message_bad');
			$this->redirect(array('controller' => 'Users', 'action' => 'login'));
		}
		$this->layout = 'admin_login_layout';

		if ($this->request->is('post')) {
			$this->User->set($this->request->data);

			
				$conditions = array(
					'User.email' => $this->request->data['User']['username'],
					'User.status' => 1,
					'User.role_id' => 1,
				);
				$result = $this->User->find('first', array(
					'fields' => array('id', 'firstname', 'lastname', 'email'),
					'conditions' => $conditions,
				));

				if (isset($result['User'])) {
					$key = Security::hash(CakeText::uuid(), 'sha512', true);
					$hash = sha1($result['User']['firstname'] . rand(0, 100));
					$url = Router::url(array('controller' => 'Users', 'action' => 'reset', 'admin' => true), true) . '/' . $key . '#' . $hash;
					$ms = $url;

					$ms = wordwrap($ms, 1000);
					//debug($url);

					$result['User']['tokenhash'] = $key;
					$this->User->id = $result['User']['id'];
					$name = $result['User']['firstname'] . " " . $result['User']['lastname'];
					$this->User->savefield('tokenhash', $key);




					$logoName = $this->General->GetConfigValue('config_logo');
					$logo = $this->General->CropImage($logoName, 140, 50);

					$fb = SITE_URL . 'img/f.png';
					$twitter = SITE_URL . 'img/t.png';
					$gplus = SITE_URL . 'img/g.png';
					$youtube = SITE_URL . 'img/u.png';

					$html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

                    <div style="height:100%;width:100%;" align="center">
                      <div style="width:644px; padding:0px; text-align:left; height:auto; min-height:100px; border:3px solid #337ab7; border-radius:5px;background-repeat: repeat;">

                        <div align="center" style="text-align:center;padding: 15px 30px;background:#eee;"><a href="[URL]"><img src="[LOGO]"></a> </div>

                        <div align="center" style="background:#fff; height:auto; padding:20px 10px;color:#43494e; font-size:13px;font-family: Verdana, sans-serif;font-weight:400;"><div style="width=100%;font-size: 14px;color:#43494e;text-align:justify;line-height: 1.5;padding:0 10px;">
                            <p style="margin:0;padding-bottom: 15px;">You recently initiated a password reset for your​ Account. To complete the process, click the link below.</p>
                            <p style="margin:0;padding-bottom: 15px;"><a href="[LINK]">Reset Now >></a></p>
                            <p style="margin:0;padding-bottom: 4px;"><b>Note:</b></p>
                            <p style="margin:0;padding-bottom: 15px;">This link will expire three hours after this email was sent. <br />
                             If you did not request to reset your password.<br /> Ignore this mail and you can continue to use the password as you remember it.</p>

                         </div>
                       </div>

                          </div>
                      </div>
                    </div>';

					$body = str_replace(
						array('[LOGO]', '[LINK]', '[URL]', '[PLINK]'),
						array($logo, $url, SITE_URL, SITE_URL . 'content/privacy-policy'), $html);



			

			 require(APP . 'Vendor' . DS . 'PhpMailer' . DS . 'class.phpmailer.php');

              
                $mail = new PHPMailer();

                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );

                $mail->IsSMTP(); // telling the class to use SMTP
                $mail->SMTPDebug  = 0;
                $mail->SMTPAuth = true; // enable SMTP authentication
                //	$mail->SMTPSecure = "ssl"; // sets the prefix to the servier
                $mail->Host       = SMTP_HOST;      		// sets GMAIL as the SMTP server
                $mail->Port       = PORT;                   		// set the SMTP port for the GMAIL server
                $mail->Username   = SMTP_USER;   // GMAIL username
                $mail->Password   = SMTP_PASSWORD;             // GMAIL password

                $mail->SetFrom(PRIMARY_EMAIL_ACCOUNT, ACCOUNT_EMAIL_NAME);

                $mail->AddReplyTo(PRIMARY_EMAIL_ACCOUNT, ACCOUNT_EMAIL_NAME);

                $mail->Subject = "Password reset request";

                $mail->AltBody = $body; // optional, comment out and test

                $mail->MsgHTML($body);

                $mail->AddAddress($this->request->data['User']['username'], ACCOUNT_EMAIL_NAME);


	
				if ($mail->Send()) {

						$this->User->id = $result['User']['id'];

						$this->User->saveField('reset_date', date('Y-m-d H:i:s'));

						$this->Session->setFlash('Please check your email for recover your password!', 'message_good');
						$this->redirect(array('controller' => 'Users', 'action' => 'login'));
						//$this->redirect(array('controller' => 'Home', 'action' => 'index'));
					} else {
						$this->Session->setFlash('Please try again Error occurred while sending email', 'message_bad');
						$this->redirect(array('controller' => 'Users', 'action' => 'forgot_password'));
					}
				} else {
					$this->Session->setFlash('Invalid email address please enter correct email address', 'message_bad');
				}
			
		}
	}



	public function admin_reset() {
		$this->layout = 'admin_login_layout';
		$Session_data = $this->Session->read('Auth.Admin');
		if (!empty($Session_data)) {
			$this->redirect(array('controller' => 'Home', 'action' => 'index'));
		}


		if (isset($this->request->params['pass'][0])) {
			$conditions = array(
				'User.tokenhash' => $this->request->params['pass'][0],
				"User.reset_date > DATE_SUB( NOW( ) , INTERVAL 24 HOUR)",
				'User.status' => 1,
			);
			$result = $this->User->find('first', array(
				'contain' => array(),
				'fields' => array('id'),
				'conditions' => $conditions,
			));
		if (!empty($result)) {
				if ($this->request->is('post')) {
					$this->User->set($this->request->data);

					$this->User->id = $result['User']['id'];
					$this->User->savefield('tokenhash', '');
					$this->User->savefield('password', $this->request->data['User']['password']);
					$this->Session->setFlash('Your Password Reset Successfully now you can login to your account', 'message_good');
					$this->redirect(array('action' => 'login'));

				}
			} else {
				$this->Session->setFlash('Your Password reset link is expired please try again', 'message_bad');
				$this->redirect(array('action' => 'forgot_password'));
			}
		} else {
			$this->Session->setFlash('Invalid link', 'message_bad');
			$this->redirect(array('action' => 'forgot_password'));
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

}