<?php
error_reporting(0);

if(count($_POST) == 0) {
	header("Location: /");
	exit;
}

include("include/class.phpmailer.php");
include("include/class.smtp.php");

function smail($to, $subject, $message, $from_name = "Обратная связь Satphone") {
	 $from_name = iconv("UTF-8", "windows-1251",  $from_name);
	 $subject = iconv("UTF-8", "windows-1251",  $subject);
	 $message = iconv("UTF-8", "windows-1251",  $message);

	$mail             = new PHPMailer();
	$mail->IsSMTP();
	$mail->SMTPAuth   = true;
	$mail->Host       = "ssl://smtp.gmail.com";
	$mail->Port       = 465;
	$mail->Username   = "phonebub@gmail.com";
	$mail->Password   = "leshaya90";
	//$mail->From       = $from_addr;
	$mail->FromName   = $from_name;
	$mail->Subject    = $subject;
	$mail->Body       = $message;
	$mail->CharSet    = 'windows-1251';
	$mail->AddAddress($to);

	return $mail->Send();
}


$msg =
	'Имя: ' . $_POST['name'] . "\r\n" .
	'Телефон: ' . $_POST['phone'] . "\r\n" .
	'Почта: ' . $_POST['email'] . "\r\n\r\n" .
	"------------------------------" . "\r\n" .
	'Сообщение: ' . $_POST['message'];


smail("a.bub@me.com", "Обратная связь SATPHONE", $msg);

header("Location: done.php");
exit;