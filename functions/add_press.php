<?php

	$user_login = $_POST['user_login'];
	$press = $_POST['add_press'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_press = $user['press'] + $press;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$press_exp = $press * 4;
	$user_exp = $user['experience'] + $press_exp;
	$press_energy = $press * 0.1;
	$user_energy = $user['energy'] + $press_energy;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `press`='$user_press', `experience`='$user_exp', `energy`='$user_energy' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `press`) VALUES ('$user_login', '$month', '$day', '$press')");
	}
	else {
		$day_press = $reviews['press'] + $press;
		$mysql->query("UPDATE `counter_review` SET `press`='$day_press' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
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