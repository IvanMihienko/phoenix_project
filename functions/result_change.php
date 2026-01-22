<?php
	
	$review_id = $_POST['review_id'];
	$result_change = $_POST['result_change'];
	$lesson_id = $_POST['lesson_id'];

	require "connect.php";
	$mysql->query("UPDATE `reviews` SET `result`='$result_change' WHERE `id`='$review_id'");
	$result = $mysql->query("SELECT * FROM `lessons` WHERE `id`='$lesson_id'");
	$lessons = $result->fetch_assoc();
	$lesson_name = $lessons['name'];

	$result2 = $mysql->query("SELECT * FROM `reviews` WHERE `id`='$review_id'");
	$reviews = $result2->fetch_assoc();
	$review_login = $reviews['login'];

	$result3 = $mysql->query("SELECT * FROM `users` WHERE `login`='$review_login'");
	$users = $result3->fetch_assoc();
	$user_mail = $users['email'];

	if($result_change == 1){
		$review_result = 'Принято';
	}
	else {
		$review_result = 'Не принято';
	}

	$mysql->close();

	require_once('phpmailer/PHPMailerAutoload.php');
	$mail = new PHPMailer;
	$mail->CharSet = 'utf-8';

	//$mail->SMTPDebug = 3;                               // Enable verbose debug output

	$mail->isSMTP();                                      // Set mailer to use SMTP
	$mail->Host = 'smtp.gmail.com';  																							// Specify main and backup SMTP servers
	$mail->SMTPAuth = true;                               // Enable SMTP authentication
	$mail->Username = 'projectphoenix.push'; // Ваш логин от почты с которой будут отправляться письма
	$mail->Password = 'ko09lo06min95'; // Ваш пароль от почты с которой будут отправляться письма
	$mail->SMTPSecure = 'ssl';                            // Enable TLS encryption, `ssl` also accepted
	$mail->Port = 465; // TCP port to connect to / этот порт может отличаться у других провайдеров

	$mail->setFrom('push@project-phoenix.ru'); // от кого будет уходить письмо?
	$mail->addAddress($user_mail);     // Кому будет уходить письмо 
	//$mail->addAddress('ellen@example.com');               // Name is optional
	//$mail->addReplyTo('info@example.com', 'Information');
	//$mail->addCC('cc@example.com');
	//$mail->addBCC('bcc@example.com');
	//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
	//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
	$mail->isHTML(true);                                  // Set email format to HTML

	$mail->Subject = 'Задание '.$review_result;
	$mail->Body    = 'Ваше задание в уроке '.$lesson_name.'<b> '.$review_result.'!</b><br><a href="http://проект-феникс.рф/lesson_pro.php?id='.$lesson_id.'">Перейти к уроку</a>';
	$mail->AltBody = '';

	$mail->send();

	header('Location: ../lesson_pro.php?id='.$lesson_id);

?>