<?php
	
if(isset($_POST['submit'])){
header('Content-type: application/json');
	$status = array(
		'type'=>'success',
		'message'=>'تم الأرسال بنجاح!'
	);

    $name = @trim(stripslashes($_POST['name'])); 
    $email = @trim(stripslashes($_POST['email'])); 
    $subject = @trim(stripslashes($_POST['subject'])); 
    $message = @trim(stripslashes($_POST['message'])); 

    $email_from = $email;
$email_to = 'm.elbana952014@gmail.com';
   // $email_to = 'kh@grt-banha.com';

    $body = 'Name: ' . $name . "\n\n" . 'Email: ' . $email . "\n\n" . 'Subject: ' . $subject . "\n\n" . 'Message: ' . $message;

    $success = @mail($email_to, $subject, $body, 'From: <'.$email_from.'>');

   echo json_encode($status);
  die;
//die("<meta http-equiv='refresh' content='0; url=http://www.grt-banha.com/contact.php'> ");
}