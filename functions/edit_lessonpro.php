<?php
	
	$lesson_name = $_POST['lesson_name'];
	$lesson_desc = $_POST['lesson_desc'];
	$lesson_id = $_POST['lesson_id'];

	require "connect.php";
	$mysql->query("UPDATE `lessons` SET `name`='$lesson_name', `text`='$lesson_desc' WHERE `id`='$lesson_id'");
	$mysql->close();
	header('Location: ../lesson_pro.php?id='.$lesson_id);

?>