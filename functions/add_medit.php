<?php

	$user_login = $_POST['user_login'];
	$medit = $_POST['add_medit'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_medit = $user['medit'] + $medit;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$medit_exp = $medit * 35;
	$user_exp = $user['experience'] + $medit_exp;
	$medit_mana = $medit * 0.5;
	$user_mana = $user['mana'] + $medit_mana;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `medit`='$user_medit', `experience`='$user_exp', `mana`='$user_mana' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `medit`) VALUES ('$user_login', '$month', '$day', '$medit')");
	}
	else {
		$day_medit = $reviews['medit'] + $medit;
		$mysql->query("UPDATE `counter_review` SET `medit`='$day_medit' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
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