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
	$user_photo = $user['photo'];
	$user_captain = $user['captain'];
	$mysql->query("INSERT INTO `reviews` (`login`, `name`, `surname`, `date`, `text`, `photo`, `lesson`, `result`) VALUES ('$user_login', '$user_name', '$user_surname', '$review_date', '$lesson_comment', '$user_photo', '$lesson_id', '$review_result')");
	$last_id = $mysql->insert_id;
	$mysql->query("INSERT INTO `reviews_images` (`r_id`) VALUES ('$last_id')");

	if (isset($_FILES)){
		foreach ($_FILES['lesson_file']['name'] as $k=>$v){
			move_uploaded_file($_FILES['lesson_file']['tmp_name'][$k], '../img/uploads/' . $_FILES['lesson_file']['name'][$k]);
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

	$result3 = $mysql->query("SELECT * FROM `lessons` WHERE `id`='$lesson_id'");
	$lessons = $result3->fetch_assoc();
	$lesson_name = $lessons['name'];
	$mysql->close();

	$token = "896855025:AAGCz8_3fILl8munavnmmNZ0eV8gPV3KO8Q";
	$chat_id = "-295000622";
	$arr = array(
	  'Урок: ' => $lesson_name,
	  'Капитан' => '@'.$user_captain,
	  'Участник: ' => $user_login,
	  'Ссылка: ' => 'http://проект-феникс.рф/lesson_pro.php?id='.$lesson_id
	);

	foreach($arr as $key => $value) {
	  $txt .= "<b>".$key."</b> ".$value."%0A";
	};

	$sendToTelegram = fopen("https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&parse_mode=html&text={$txt}","r");

	header('Location: ../lesson_pro.php?id='.$lesson_id);

?>