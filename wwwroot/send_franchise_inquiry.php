<?php
if(isset($_POST))
	{
	 
		// print_r($_POST);die;

		  require_once 'phpmailer/PHPMailerAutoload.php';
		  $first_name = check_input($_POST['first_name']);
		  $last_name = check_input($_POST['last_name']);
		  $city = check_input($_POST['city']);
		  $contact_no = check_input($_POST['contact_no']);
		  $email = check_input($_POST['email']);
		  $message = check_input($_POST['message']);
		  $url="index.html#franchise";
		 

		  $to = 'inquiry@lapinozusa.com';
		  //$from_email="iampatelprince@gmail.com";
		  $from_email=$email;
		  $cc="lapinozeastusa@gmail.com";
		  $cc1="redmillvaluemart@gmail.com";
		  $cc2="ketul9015@gmail.com";
		  $cc2="iampatelprince@gmail.com";
		   
		  $subject = 'Franchise Inquiry from Website';

		  
		  if ($first_name == ""){
			$error="Please enter first name.";
		  }
		  elseif ($last_name == ""){
			$error="Please enter last name.";
		  }
		  elseif ($city == ""){
			$error="Please enter city name.";
		  }
		  elseif ($contact_no == ""){
			$error="Please enter contact details.";
		  }
		  elseif (validate_phone($contact_no) == false){
			$error="Please enter valid contact no.";
		  }
		  elseif ($email == ""){
			$error="Please enter email.";
		  }
		  elseif (validate_email($email) == false){
			$error="Please enter valid email.";
		  }
		  else{
			$error="";
		  }
		  if($error=="")
			{ 
				$path="";
				$messages ='<html>
					  <head>
						  <meta charset="utf-8">
						  <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
						  <meta http-equiv="X-UA-Compatible" content="IE=edge">
						  <title> Franchise Inquiry  </title>
					  </head>
					  <body style="font-family: arial; padding: 0px; margin: 0px;">
					  <div class="mailBlock" style="width: 600px; max-width: 100%; margin: 0 auto;">
							  <table border="0" cellpadding="0" cellspacing="0" width="600" align="center" style="border: 1px solid #ccc;">
								  <tr>
									  <td valign="middle" height="80" style="background-color: #F0F0F0;" align="center">
										  <table border="0" cellpadding="0" cellspacing="0" width="90%" class="tableGray" style="width: 90%;" align="center">
											  <tr>
												  <td>
													  <label><B>Franchise Inquiry Details</b></label>
												  </td>
											  </tr>
										  </table>
									  </td>
								  </tr>
								  <tr>
									  <td height="20"></td>
								  </tr>
								  <tr>
									  <td align="center">
									  <table class="tableWhite padding100_40" style="width: 90%; background-color: #fff;" align="center">
										 
										<tr>
											<td align=left valign=top width="150px"><b>Name :</b></td>
											<td align=left valign=top> '.$first_name.' '.$last_name.' </td>
										</tr>
										<tr><td colspan="2" height=15></td></tr>
										<tr>
										  <td align=left valign=top width="150px"><b>City :</b></td>
										  <td align=left valign=top> '.$city.'</td>
										</tr>
										<tr><td colspan="2" height=15></td></tr>
										<tr>
										  <td align=left valign=top width="150px"><b>Contact No :</b></td>
										  <td align=left valign=top>'.$contact_no.' </td>
										</tr>
										<tr><td colspan="2" height=15></td></tr>
										<tr>
										  <td align=left valign=top width="150px"><b>Email :</b></td>
										  <td align=left valign=top> '.$email.'</td>
										</tr>
										
										<tr><td colspan="2" height=15></td></tr>
										<tr>
										<td align=left valign=top width="150px"><b>Message :</b></td>
										<td align=left valign=top>'.$message.'</td>
									</tr>

									  </table>
									  </td>
								  </tr>        
								
								  <tr>
									  <td height="40"></td>
								  </tr>
								  <tr>
									  <td valign="middle" height="75" style=" background-color: #212121;" align="center">
										  <table border="0" cellpadding="0" cellspacing="0" class="footer" style="width: 90%;" align="center">
											  <tr>                          
												  <td class="wid50" valign="middle">
													  <p class="footerRight" style="text-align: center; font-family:Arial; color: #888888; font-size: 11px;">Copyright ©2025 La Pinoz Pizza Restaurant. All rights reserved.</p>
												  </td>
											  </tr>
										  </table>
									  </td>
								  </tr>
							  </table>
						  </div>
					  </body>
				</html>';
				
				//echo $messages; die;
			  
		   
				require_once './phpmailer/PHPMailerAutoload.php';

				$SMTPOptions = array(
				  'ssl' => array(
					'verify_peer' => false,
					'verify_peer_name' => false,
					'allow_self_signed' => true
				  )
				);

				$mail = new PHPMailer();

					$mail->SMTPOptions = $SMTPOptions;
					$mail->IsSMTP();
					$mail->SMTPAuth = true;
					$mail->SMTPSecure = 'ssl';
					//$mail->Host = "localhost";
					//$mail->Port = 25;
					$mail->Host = "mail.lapinozusa.com";
					$mail->Port = 465;
					$mail->Username = 'no-reply@lapinozusa.com';
					$mail->Password = 'Firefox@001';
					$mail->Subject = $subject;
					$mail->SetFrom($from_email,$first_name);
					$mail->Body=$messages;
					$mail->isHTML(true);


					// if($attach!="")
					// { 
					//   $mail->AddAttachment($attach);
					// }

					if(!empty($to))
					{
					  if(is_array($to) && count($to)>1)
					  {
						foreach($to as $email)
						{ 
						   $mail->AddAddress($email);
						}
					  }
					  else
					  {
						$mail->AddAddress($to);
					  }
					}
					
					if($cc != "")
					{
						$mail->AddCC($cc);
					}
					
					if($cc1 != "")
					{
						$mail->AddCC($cc1);
					}
					
					if($cc2 != "")
					{
						$mail->AddCC($cc2);
					}
					
					if($cc3 != "")
					{
						$mail->AddCC($cc3);
					}

					if(!$mail->Send()) 
					{
					  $mail_status = "Mailer Error: " . $mail->ErrorInfo;
					  echo $mail_status; die;
					  $mail_status=0;
					  // return false;
					}
					else
					{
					  $mail_status = 1;
					  // return true;
					}

					if($mail_status==1){
					   header('location:'.$url);
					}else{
					   echo "Something wrong you entered please try again. <a href='".$url."' >Back</a>";
					}
			}
		   else
			{
				echo $error." <a href='".$url."' >Back</a>";
			}
	}
  	else
	{
  		echo "Something wrong you entered please try again. <a href='".$url."' >Back</a>";
	}
	
    function validate_email($email){
      
        // Remove all illegal characters from email
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
      
        // Validate e-mail
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return true;
        } else {
            return false;
        }
      }
    function validate_number($num){
        // Validate number
        if (filter_var($num, FILTER_VALIDATE_INT)) {
            return true;
        } else {
            return false;
        }
      }
	  
    function validate_phone($phone)
      {
          $phone=str_replace("+","",$phone);
          if(preg_match('/^[0-9]{8}+$/', $phone)){
            return true;
          }
          elseif(preg_match('/^[0-9]{9}+$/', $phone)){
            return true;
          }
          elseif(preg_match('/^[0-9]{10}+$/', $phone)){
            return true;
          }
          else{
            return false;
          }
      }
    function check_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = strip_tags($data);
        $data = htmlspecialchars($data);
        // $data = xss_clean($data);
        //$data = mysql_real_escape_string($data);
        return $data;
      }
     
      
?>