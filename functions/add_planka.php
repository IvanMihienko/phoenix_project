<?php

	$user_login = $_POST['user_login'];
	$planka = $_POST['add_planka'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_planka = $user['planka'] + $planka;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$planka_exp = $planka * 0.15;
	$user_exp = $user['experience'] + $planka_exp;
	$planka_energy = $planka * 0.014;
	$user_energy = $user['energy'] + $planka_energy;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `planka`='$user_planka', `experience`='$user_exp', `energy`='$user_energy' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `planka`) VALUES ('$user_login', '$month', '$day', '$planka')");
	}
	else {
		$day_planka = $reviews['planka'] + $planka;
		$mysql->query("UPDATE `counter_review` SET `planka`='$day_planka' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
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