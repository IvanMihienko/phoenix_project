<?php

	$user_login = $_POST['user_login'];
	$water = $_POST['add_water'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_water = $user['water'] + $water;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$water_exp = $water * 10;
	$user_exp = $user['experience'] + $water_exp;
	$water_mana = $water/10;
	$user_mana = $user['mana'] + $water_mana;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `water`='$user_water', `experience`='$user_exp', `mana`='$user_mana' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `water`) VALUES ('$user_login', '$month', '$day', '$water')");
	}
	else {
		$day_water = $reviews['water'] + $water;
		$mysql->query("UPDATE `counter_review` SET `water`='$day_water' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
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