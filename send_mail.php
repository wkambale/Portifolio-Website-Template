<?php 
	require_once 'src/EmailHelper.php';

	if(isset($_POST['submit'])){
		$fname = $_POST['name'];	
		$email = $_POST['email'];
		$msg = $_POST['message'];

		$to = 'tisaac071@gmail.com';
		$subject = 'Comment From Website';
		$message = EmailHelper::composeMessage($fname, $email, $msg);
		$headers = EmailHelper::getHeaders($email);

		if(mail($to, $subject, $message, $headers)){
			echo "<h1>Sent Message Succesfully! Thank you"." ".$fname.", We will contact you shortly!</h1>";
		}
		else{
			echo "<h1>Something Went Wrong, Please try again Later!</h1>";
		}
	}
 ?>