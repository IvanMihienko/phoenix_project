<?php

	$user_login = $_POST['user_login'];
	$km = $_POST['add_km'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_km = $user['km'] + $km;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$km_exp = $km * 10;
	$user_exp = $user['experience'] + $km_exp;
	$km_energy = $km;
	$user_energy = $user['energy'] + $km_energy;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `km`='$user_km', `experience`='$user_exp', `energy`='$user_energy' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `km`) VALUES ('$user_login', '$month', '$day', '$km')");
	}
	else {
		$day_km = $reviews['km'] + $km;
		$mysql->query("UPDATE `counter_review` SET `km`='$day_km' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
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