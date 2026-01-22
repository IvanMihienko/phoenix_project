<?php

	$user_mail = $_POST['user_mail'];
	$user_status = $_POST['user_status'];

	require "connect.php";
	$result = $mysql->query("SELECT * FROM `users` WHERE `email` = '$user_mail'");
	$user = $result->fetch_assoc();
	if(count($user) == 0){
		$mysql->query("INSERT INTO `users` (`email`, `status`) VALUES ('$user_mail', '$user_status')");
		header('Location: ../users.php');
	}
	$mysql->close();

?>