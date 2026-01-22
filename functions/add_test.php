<?php

	require 'connect.php';
	$result = $mysql->query("SELECT * FROM `users` ORDER BY `experience` DESC");
	$user = $result->fetch_assoc();
	foreach ($result as $item){
		$user_login = $item['login'];
		$user_level = $item['level'];
		$exp = $item['experience'];
		$user_exp_next = 100 * pow(1.8, $user_level);

		if($exp >= $user_exp_next){
			$user_level = $user_level + 1;
		}

		$user_water_exp = $item['water'] * 10;
		$user_water_pok = $item['water'] * 0.1;

		$user_dush_exp = $item['dush'] * 40;
		$user_dush_pok = $item['dush'] * 0.5;

		$user_prised_exp = $item['prised'];
		$user_prised_pok = $item['prised'] * 0.04;

		$user_otjim_exp = $item['otjim'];
		$user_otjim_pok = $item['otjim'] * 0.04;

		$user_km_exp = $item['km'] * 2;
		$user_km_pok = $item['km'];

		$user_exp = $user_water_exp + $user_dush_exp + $user_prised_exp + $user_otjim_exp + $user_km_exp;
		$user_strength = $user_prised_pok + $user_otjim_pok;
		$user_energy = $user_km_pok;
		$user_mana = $user_water_pok + $user_dush_pok;

		$mysql->query("UPDATE `users` SET `level`='$user_level', `experience`='$user_exp', `strength`='$user_strength', `energy`='$user_energy', `mana`='$user_mana' WHERE `login`='$user_login'");

?>

<p><?php echo $item['login'];?> - Уровень: <?php echo $item['level'];?> - Опыт: <?php echo $item['experience'];?> - Next опыт: <?php echo $user_exp_next;?></p>

<?php
	}
?>