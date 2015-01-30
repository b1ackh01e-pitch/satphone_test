<?php
	
$name = $_POST['u_name'];
$phone = $_POST['u_tel'];
$email_address = $_POST['u_mail'];
$message = $_POST['tovar_url'];
$tovar = $_POST['zakaz_type'];
	
// create email body and send it	
$to = 'info@satphone.com.ua'; // PUT YOUR EMAIL ADDRESS HERE
$email_subject = "Satphone заказ:  $tovar"; // EDIT THE EMAIL SUBJECT LINE HERE
$email_body = "Заказ товара онлайн."."Детали:<br>Имя: $name<br>Телефон: $phone<br>Email: $email_address<br>Товар:\n$message";
$headers = "From: noreply@satphone.com.ua\n";
$headers .= "Reply-To: $email_address";	

	
// mail($to,$email_subject,$email_body,$headers);

include_once "lib/swift_required.php";
$config = parse_ini_file("application.ini");

$transport = Swift_SmtpTransport::newInstance($config['resources.mail.transport.host'], $config['resources.mail.transport.port']);
$transport->setUsername($config['resources.mail.transport.username']);
$transport->setPassword($config['resources.mail.transport.password']);
$mailer = Swift_Mailer::newInstance($transport);


$from = $config['email'];
$name = $config['name'];

$message = Swift_Message::newInstance()
    ->setSubject($email_subject)
    ->setFrom(array($from => $name))
    ->setTo(array($to))
    ->setBody($email_body, 'text/html');

$headers = $message->getHeaders();
$headers->addTextHeader('X-MC-Tags', 'contactMail');
$mailer->send($message);



header("Location: ../done.php");
exit;	
?>