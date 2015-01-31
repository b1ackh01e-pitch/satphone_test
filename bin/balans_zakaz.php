<?php
	
$phone = $_POST['u_tel'];
$message = $_POST['tovar_url'];
$tovar = $_POST['zakaz_type'];
$satphone = $_POST['sat_tel'];
$operator = $_POST['operator'];
$time = $_POST['time'];
	
// create email body and send it	
$to = 'info@satphone.com.ua'; // PUT YOUR EMAIL ADDRESS HERE
$email_subject = "Satphone ваучер:  $tovar"; // EDIT THE EMAIL SUBJECT LINE HERE
$email_body = "Заказ пополнения онлайн."."Детали:<br>Контактный номер: $phone<br>Оператор: $operator\r\n $time <br>Спутниковый номер: $satphone<br>Товар:\n$message";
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