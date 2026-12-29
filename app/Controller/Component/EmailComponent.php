<?php
App::uses('Component', 'Controller');
class EmailComponent extends Component {
	public $showMsg;
	public $components = array('General','Session');

	public function SMTP($bcc, $cc, $to, $subject, $message, $attachment) {

		require APP . 'Vendor' . DS . 'PhpMailer' . DS . 'class.phpmailer.php';
		$mail = new PHPMailer();
		$mail->SMTPOptions = array(
			'ssl' => array(
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true,
			),
		);

	 $array=array(
    'config_from_email',
    'config_from_name',
    'config_replay_email',
    'config_replay_name',
    'config_SMTP_hostname',
    'config_mail_port',
    'config_SMTP_username',
    'config_SMTP_password',
    );



$config_data=$this->GetConfigValueArray($array,'configarray_email');


		$mail->IsSMTP(); // telling the class to use SMTP
		$mail->SMTPDebug = 0;
		$mail->SMTPAuth = true; // enable SMTP authentication
		//  $mail->SMTPSecure = "ssl"; // sets the prefix to the servier
		$mail->Host = $config_data['config_SMTP_hostname']; // sets GMAIL as the SMTP server
		$mail->Port = $config_data['config_mail_port']; // set the SMTP port for the GMAIL server
		$mail->Username = $config_data['config_SMTP_username']; // GMAIL username
		$mail->Password = $config_data['config_SMTP_password']; // GMAIL password
		$mail->SetFrom($config_data['config_from_email'], $config_data['config_from_name']);
		$mail->AddReplyTo($config_data['config_replay_email'], $config_data['config_replay_name']);
		
		$mail->Subject = $subject;
		$mail->AltBody = $message; // optional, comment out and test
		$mail->MsgHTML($message);

		foreach ($bcc as $bccemail => $bccname) {
			$mail->AddBCC($bccemail, $bccname);
		}
		foreach ($cc as $ccemail => $ccname) {
			$mail->AddCC($ccemail, $ccname);
		}
		foreach ($to as $toemail => $toname) {
			$mail->AddAddress($toemail, $toname);
		}

		foreach ($attachment as $attachment_name => $attachment_path) {
			if (!empty($attachment_path)) {
				$mail->AddAttachment($attachment_path); // attachment
			}
		}

		return $mail->Send();

	}
	public function moveFile($FILES, $field_key,$outputfile, $folder, $no_image) {
			
		if (count($FILES[$field_key])>0) {
			$File = $FILES[$field_key];
			$ext = explode('.', $File['name']);
			$path = UPLOAD_PATH . $folder;
			$fname = $outputfile . time() .".". end($ext);

			move_uploaded_file($FILES[$field_key]["tmp_name"], $path . $fname);
			$img_path = $folder . $fname;
		} else {
			$img_path = $no_image;
		}

		return $img_path;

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

				if ($value['Setting']['config_key'] == "config_from_email") {
					$Data['config_from_email'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_from_name") {
					$Data['config_from_name'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_replay_email") {
					$Data['config_replay_email'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_replay_name") {
					$Data['config_replay_name'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_SMTP_hostname") {
					$Data['config_SMTP_hostname'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_mail_port") {
					$Data['config_mail_port'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_SMTP_username") {
					$Data['config_SMTP_username'] = $value['Setting']['config_value'];
				}

				if ($value['Setting']['config_key'] == "config_SMTP_password") {
					$Data['config_SMTP_password'] = $value['Setting']['config_value'];
				}


				

			}
		}

		Cache::delete('configarray_email');
		Cache::write('configarray_email', $Data);

		return $Data;

	}


}