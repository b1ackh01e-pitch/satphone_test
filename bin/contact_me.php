<?php
// check if fields passed are empty
if(empty($_POST['name'])  		||
   empty($_POST['phone']) 		||
   empty($_POST['email']) 		||
   empty($_POST['message'])	||
   !filter_var($_POST['email'],FILTER_VALIDATE_EMAIL))
   {
	echo "Заполнены не все поля!";
	return false;
   }
	
$name = $_POST['name'];
$phone = $_POST['phone'];
$email_address = $_POST['email'];
$message = $_POST['message'];
	
// create email body and send it	
$to = 'info@satphone.com.ua'; // PUT YOUR EMAIL ADDRESS HERE
$email_subject = "Satphone обратная связь от:  $name"; // EDIT THE EMAIL SUBJECT LINE HERE
$email_body = "Сообщение отправлено через форму обратной связи.\n\n"."Детали:\n\nName: $name\n\nPhone: $phone\n\nEmail: $email_address\n\nMessage:\n$message";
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


return true;			
?>