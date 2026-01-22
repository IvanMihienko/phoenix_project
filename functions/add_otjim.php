<?php

	$user_login = $_POST['user_login'];
	$otjim = $_POST['add_otjim'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_otjim = $user['otjim'] + $otjim;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$otjim_exp = $otjim * 1;
	$user_exp = $user['experience'] + $otjim_exp;
	$otjim_strength = $otjim * 0.05;
	$user_strength = $user['strength'] + $otjim_strength;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `otjim`='$user_otjim', `experience`='$user_exp', `strength`='$user_strength' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `otjim`) VALUES ('$user_login', '$month', '$day', '$otjim')");
	}
	else {
		$day_otjim = $reviews['otjim'] + $otjim;
		$mysql->query("UPDATE `counter_review` SET `otjim`='$day_otjim' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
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