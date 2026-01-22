<?php

	require 'connect.php';

	$result = $mysql->query("SELECT * FROM `users` WHERE `status`='Gold'");
	$result2 = $mysql->query("SELECT * FROM `users` WHERE `status`='GOLD'");
	$result3 = $mysql->query("SELECT * FROM `users` WHERE `status`=''");
	$result4 = $mysql->query("SELECT * FROM `users` WHERE `status`='Игрок'");

	

	foreach($result3 as $item){
		$user_id = $item['id'];
		//$mysql->query("DELETE FROM `users` WHERE `id`='$user_id'");
		$mysql->query("UPDATE `users` SET `active`='1', `status`='Игрок' WHERE `id`='$user_id'");
	}

	foreach($result4 as $item){
		$user_id = $item['id'];
		//$mysql->query("DELETE FROM `users` WHERE `id`='$user_id'");
		$mysql->query("UPDATE `users` SET `active`='1' WHERE `id`='$user_id'");
	}

	$mysql->close();

?>