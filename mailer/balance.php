<?php
// use actual sendgrid username and password in this section
$url = 'https://api.sendgrid.com/'; 
$user = 'abub'; // place SG username here
$pass = 'y90b0104'; // place SG password here

// grabs HTML form's post data; if you customize the form.html parameters then you will need to reference their new new names here
$subject = $_POST['subject'];
$tovar = $_POST['tovar'];
$tovar_url = $_POST['tovar_url'];
$operator = $_POST['operator'];
$iridium = $_POST['iridium'];
$inmarsat = $_POST['inmarsat'];
$thuraya = $_POST['thuraya'];
$sim_number = $_POST['sim_number'];
$paid = $_POST['paid'];
$u_name = $_POST['u_name'];
$u_tel = $_POST['u_tel'];
$u_mail = $_POST['u_mail'];

// note the above parameters now referenced in the 'subject', 'html', and 'text' sections
// make the to email be your own address or where ever you would like the contact form info sent
$params = array(
    'api_user'  => "$user",
    'api_key'   => "$pass",
    'to'        => "a.bub@me.com", // set TO address to have the contact form's email content sent to
    'subject'   => "$subject", // Either give a subject for each submission, or set to $subject
    'html'      => "<html><head><title> Новая активация:</title><body>
    <b>Товар:</b> $tovar\n<br>
    <b>Ссылка:</b> $tovar_url\n<br>
    <hr>
    <b>Оператор:</b> $operator\n<br>
    <b>Ваучер:</b> $iridium / $inmarsat / $thuraya \n<br>
    <b>Номер сим:</b> $sim_number\n<br>
    <b>Оплачено:</b> $paid\n<br>
    <hr>
    <b>Имя:</b> $u_name\n<br>
    <b>Телефон:</b> $u_tel\n<br>
    <b>Email:</b> $u_mail </body></head></html>", // Set HTML here.  Will still need to make sure to reference post data names
    'from'      => "new@satphone.com.ua", // set from address here, it can really be anything
  );

$request =  $url.'api/mail.send.json';

// Generate curl request
$session = curl_init($request);
// Tell curl to use HTTP POST
curl_setopt ($session, CURLOPT_POST, true);
// Tell curl that this is the body of the post
curl_setopt ($session, CURLOPT_POSTFIELDS, $params);
// Tell curl not to return headers, but do return the response
curl_setopt($session, CURLOPT_HEADER, false);
curl_setopt($session, CURLOPT_RETURNTRANSFER, true);

// obtain response
$response = curl_exec($session);
curl_close($session);


// Redirect to thank you page upon successfull completion, will want to build one if you don't alreday have one available
// Отправка юзеру письма на почту после отправки формы
header('Location: https://satphone.com.ua/done.php');
 // feel free to use whatever title you wish for thank you landing page, but will need to reference that file name in place of the present 'thanks.html'
exit();

// print everything out
print_r($response);

?> 