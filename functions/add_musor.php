<?php

	$user_login = $_POST['user_login'];
	$musor = $_POST['add_musor'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_musor = $user['musor'] + $musor;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$musor_exp = $musor * 5;
	$user_exp = $user['experience'] + $musor_exp;
	$musor_karma = 0.2 * $musor;
	$user_karma = $user['karma'] + $musor_karma;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `musor`='$user_musor', `experience`='$user_exp', `karma`='$user_karma' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `musor`) VALUES ('$user_login', '$month', '$day', '$musor')");
	}
	else {
		$day_musor = $reviews['musor'] + $musor;
		$mysql->query("UPDATE `counter_review` SET `musor`='$day_musor' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	}

	session_start();
	unset($_SESSION['user']);
	session_destroy();

	$result = $mysql->query("SELECT * FROM `users` WHERE `login` = '$user_login'");
	$user = $result->fetch_assoc();
	session_start();
	$_SESSION['user'] = $user;
	$mysql->close();
	header('Location: ../../counter.php?day='.$day.'&month='.$month);

?>