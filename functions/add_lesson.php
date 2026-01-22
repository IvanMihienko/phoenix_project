<?php

	$lesson_day = $_POST['lesson_day'];
	$lesson_month = $_POST['lesson_month'];
	$lesson_time = $_POST['lesson_time'];
	$lesson_name = $_POST['lesson_name'];
	$lesson_desc = $_POST['lesson_desc'];
	$lesson_male = $_POST['lesson_male'];

	require "connect.php";
	$mysql->query("INSERT INTO `lessons` (`day`, `month`, `time`, `name`, `text`, `male`) VALUES ('$lesson_day', '$lesson_month', '$lesson_time', '$lesson_name', '$lesson_desc', '$lesson_male')");
	$mysql->close();
	header('Location: ../lessons.php');

?>