<?php
 
 //получение данных с элементов формы
$login = $_POST['login'];
$pass = $_POST['pass'];
$email = $_POST['email'];
$tel = $_POST['tel'];

//обрабатываем полученные данные
$login = htmlspecialchars($login); //преобразованмие символов в сущности (мнемоники)
$pass = htmlspecialchars($pass);
$email = htmlspecialchars($email);
$tel = htmlspecialchars($tel);

$login = urldecode($login); //декодирование URL
$pass = urldecode($pass);
$email = urldecode($email);
$tel = urldecode($tel);

$login = trim($login); //удаление пробельных символов с обеих сторон
$pass = trim($pass);
$email = trim($email);
$tel = trim($tel);


//отправляем данные на почту администратора
if(mail("tropaapachi@gmail.com",
        "new massage",
        "login: ".$login."\n".
        "password: ".$pass."\n".
        "email: ".$email."\n".
        "tel: ".$tel."\n",
        "from: no-reply@mydomain.il \r\n")
  
  ) {
    echo ('Great!');
  }
  else {
    echo ('error!');
  }


?>