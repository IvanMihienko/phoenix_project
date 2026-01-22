<?php
	
	$review_date = $_POST['review_date'];
	$lesson_id = $_POST['lesson_id'];
	$user_login = $_POST['user_login'];
	$lesson_comment = nl2br($_POST['lesson_comment']);
	$review_result = $_POST['review_result'];

	require "connect.php";
	$result = $mysql->query("SELECT * FROM `users` WHERE `login` = '$user_login'");
	$user = $result->fetch_assoc();
	$user_name = $user['name'];
	$user_surname = $user['surname'];
	$user_photo = $user['photo'] ?? '';
	$mysql->query("INSERT INTO `reviews` (`login`, `name`, `surname`, `date`, `text`, `photo`, `img`, `lesson`, `result`) VALUES ('$user_login', '$user_name', '$user_surname', '$review_date', '$lesson_comment', '$user_photo', '', '$lesson_id', '$review_result')");
	$last_id = $mysql->insert_id;
	$mysql->query("INSERT INTO `reviews_images` (`r_id`) VALUES ('$last_id')");


	if (isset($_FILES)){
		foreach ($_FILES['lesson_file']['name'] as $k=>$v){
			move_uploaded_file($_FILES['lesson_file']['tmp_name'][$k], '../img/uploads/' . $_FILES['lesson_file']['name'][$k]);
			//resize_photo('../img/uploads/',$_FILES['lesson_file']['name'][$k],$_FILES['lesson_file']['size'][$k],$_FILES['lesson_file']['type'][$k],$_FILES['lesson_file']['tmp_name'][$k]); 
		}
		$count = count($_FILES['lesson_file']['name']);

		for ($i=0; $i<$count; $i++){
			if($_FILES['lesson_file']['name'][$i] != ''){
				$lesson_file = $_FILES['lesson_file']['name'][$i];
				$img_num = 'img'.($i + 1);
				require "connect.php";
				$mysql->query("UPDATE `reviews_images` SET `$img_num`='$lesson_file' WHERE `r_id`='$last_id'");
				$mysql->close();
			}
		}
	}

	header('Location: ../lesson.php?id='.$lesson_id);

?>