<?php 

	require 'connect.php';

	$result = $mysql->query("SELECT * FROM `users`");

	foreach($result as $item){
		$user_id = $item['id'];
		$mysql->query("UPDATE `users` SET `strength`='0', `intel`='0', `energy`='0', `mana`='0', `rich`='0', `karma`='0', `money`='0', `water`='0', `km`='0', `prised`='0', `otjim`='0', `planka`='0', `dush`='0', `medit`='0', `press`='0', `book`='0', `compliment`='0', `musor`='0', `level`='1', `experience`='0' WHERE `id`='$user_id'");
	}

	$mysql->close();

?>