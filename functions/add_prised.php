<?php

	$user_login = $_POST['user_login'];
	$prised = $_POST['add_prised'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_prised = $user['prised'] + $prised;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$prised_exp = $prised * 1;
	$user_exp = $user['experience'] + $prised_exp;
	$prised_strength = $prised * 0.05;
	$user_strength = $user['strength'] + $prised_strength;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `prised`='$user_prised', `experience`='$user_exp', `strength`='$user_strength' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `prised`) VALUES ('$user_login', '$month', '$day', '$prised')");
	}
	else {
		$day_prised = $reviews['prised'] + $prised;
		$mysql->query("UPDATE `counter_review` SET `prised`='$day_prised' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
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