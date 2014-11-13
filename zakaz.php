<?php
error_reporting(0);

trim($_POST['u_tel'] );exit;

if(count($_POST) == 0) {
	header("Location: /");
	exit;
}

if($_POST[['u_tel'] ) == '') {
echo "<h1>error</h1>";
exit;
}

include("include/class.phpmailer.php");
include("include/class.smtp.php");

function smail($to, $subject, $message, $from_name = "Заказ Satphone") {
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

if (strpos($_POST['tovar_url'], "zakaz.php") !== false || !$_POST['tovar_url']) {
	$_POST['tovar_url'] = '/';
}

$msg =
	'Тип заказа: ' . $_POST['zakaz_type'] . "\r\n" .
	'Название товара: ' . $_POST['tovar'] . "\r\n" .
	'URL: ' . $_POST['tovar_url'] . "\r\n\r\n" .
	"------------------------------" . "\r\n" .
	'Имя: ' . $_POST['u_name'] . "\r\n" .
	'Телефон: ' . $_POST['u_tel'] . "\r\n" .
	'Почтовый ящик: ' . $_POST['u_mail'];


smail("a.bub@me.com", "Заказ товара SATPHONE", $msg);

header("Location: done.php");
exit;