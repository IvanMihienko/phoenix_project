<?php

	$lesson_name = $_POST['lesson_name'];
	$lesson_desc = $_POST['lesson_desc'];
	$lesson_male = 'pro';

	require "connect.php";
	$mysql->query("INSERT INTO `lessons` (`name`, `text`, `male`) VALUES ('$lesson_name', '$lesson_desc', '$lesson_male')");
	$mysql->close();
	header('Location: ../pro.php');

?>