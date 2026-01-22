<?php

	$user_login = $_POST['user_login'];
	$dush = $_POST['add_dush'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_dush = $user['dush'] + $dush;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$dush_exp = $dush * 40;
	$user_exp = $user['experience'] + $dush_exp;
	$dush_mana = 0.5 * $dush;
	$user_mana = $user['mana'] + $dush_mana;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `dush`='$user_dush', `experience`='$user_exp', `mana`='$user_mana' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `dush`) VALUES ('$user_login', '$month', '$day', '$dush')");
	}
	else {
		$day_dush = $reviews['dush'] + $dush;
		$mysql->query("UPDATE `counter_review` SET `dush`='$day_dush' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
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