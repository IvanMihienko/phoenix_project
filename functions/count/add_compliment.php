<?php

	$user_login = $_POST['user_login'];
	$compliment = $_POST['add_compliment'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_compliment = $user['compliment'] + $compliment;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$compliment_exp = $compliment * 1;
	$user_exp = $user['experience'] + $compliment_exp;
	$compliment_karma = 0.1 * $compliment;
	$user_karma = $user['karma'] + $compliment_karma;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `compliment`='$user_compliment', `experience`='$user_exp', `karma`='$user_karma' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `compliment`) VALUES ('$user_login', '$month', '$day', '$compliment')");
	}
	else {
		$day_compliment = $reviews['compliment'] + $compliment;
		$mysql->query("UPDATE `counter_review` SET `compliment`='$day_compliment' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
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