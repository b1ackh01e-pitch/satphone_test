<?php
if ($_POST['check'] != 'antispamsat') exit('Spam decected');


$u_name = $_POST['u_name'];
$u_tel = $_POST['u_tel'];
$u_mail = $_POST['u_mail'];
$message = $_POST['info'];
$messageMail = str_replace(array("\r\n", "\r", "\n"), "<br />", $message);

$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => "https://api.sendinblue.com/v3/smtp/email",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => 
  "{\"sender\":
  {\"name\":\"Satphone NEW\",
  \"email\":\"new@satphone.com.ua\"},
  \"to\":[{\"email\":\"zelenkov@spotme.com.ua\"}],
  \"subject\":\"Форма обратной связи\",
  \"htmlContent\":\"<html><head></head><body><h3> Обращение из формы:</h3>         <hr>     <b>Имя:</b> $u_name <br>     <b>Телефон:</b> $u_tel <br>     <b>Email:</b> $u_mail <br><br> <b>Сообщение:</b> <br> $messageMail     </body></html>\"}",
  CURLOPT_HTTPHEADER => [
    "Accept: application/json",
    "Content-Type: application/json",
    "api-key: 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"
  ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
  echo "cURL Error #:" . $err;
} else {
  //echo $response;
  header('Location: https://satphone.com.ua/done-zvonok.php');
}