<?php

	require 'connect.php';

	$result = $mysql->query("SELECT * FROM `lessons` WHERE `male`!='pro'");

	//foreach($result as $item){
	//	$lesson_id = $item['id'];

	//	$mysql->query("UPDATE `lessons` SET `month`='10' WHERE `id`='$lesson_id'");
	//}

	//$mysql->close();

	//$result = $mysql->query("SELECT * FROM `lessons` WHERE (`male`='Мужской') or (`male`='Женский') ORDER BY `id`");
	foreach($result as $item){
		$lesson_id = $item['id'];
		$result2 = $mysql->query("SELECT * FROM `reviews` WHERE `lesson`='$lesson_id'");

		foreach($result2 as $item2){
			$review_id = $item2['id'];
			$result3 = $mysql->query("SELECT * FROM `reviews_images` WHERE `r_id`='$review_id'");

			$mysql->query("DELETE FROM `reviews` WHERE `id`='$review_id'");

			foreach($result3 as $item3){
				$reviewimg_id = $item3['id'];

				if($item3['img1'] != 'noimg.png'){
					$img1 = $item3['img1'];
				}
				if($item3['img2'] != 'noimg.png'){
					$img2 = $item3['img2'];
				}
				if($item3['img3'] != 'noimg.png'){
					$img3 = $item3['img3'];
				}
				if($item3['img4'] != 'noimg.png'){
					$img4 = $item3['img4'];
				}

				unlink('../img/uploads/'.$img1);
				unlink('../img/uploads/'.$img2);
				unlink('../img/uploads/'.$img3);
				unlink('../img/uploads/'.$img4);

				$mysql->query("DELETE FROM `reviews_images` WHERE `id`='$reviewimg_id'");
			}
		}
	}

	//$filename = 'kuhni-1.png';
	//unlink('../img/uploads/'.$filename);

?>