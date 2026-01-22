<?php
	
	$lesson_day = $_POST['lesson_day'];
	$lesson_month = $_POST['lesson_month'];
	$lesson_time = $_POST['lesson_time'];
	$lesson_name = $_POST['lesson_name'];
	$lesson_desc = $_POST['lesson_desc'];
	$lesson_id = $_POST['lesson_id'];
	$lesson_male = $_POST['lesson_male'];

	require "connect.php";
	$mysql->query("UPDATE `lessons` SET `day`='$lesson_day', `month`='$lesson_month', `time`='$lesson_time', `name`='$lesson_name', `text`='$lesson_desc', `male`='$lesson_male' WHERE `id`='$lesson_id'");
	$mysql->close();
	header('Location: ../lesson.php?id='.$lesson_id);

?>