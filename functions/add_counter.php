<?php

	$user_login = $_POST['user_login'];
	$water = $_POST['add_water'];

	require 'connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_water = $user['water'] + $water;

	$water_exp = $water * 10;
	$user_exp = $user['experience'] + $water_exp;

	$mysql->query("UPDATE `users` SET `water`='$user_water', `experience`='$user_exp' WHERE `login`='$user_login'");
	session_start();
	unset($_SESSION['user']);
	session_destroy();

	$result = $mysql->query("SELECT * FROM `users` WHERE `login` = '$user_login'");
	$user = $result->fetch_assoc();
	session_start();
	$_SESSION['user'] = $user;
	$mysql->close();
	header('Location: ../counter.php');

?>