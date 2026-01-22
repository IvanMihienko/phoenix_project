<?php

	$user_login = $_POST['user_login'];
	$book = $_POST['add_book'];
	$month = $_POST['counter_month'];
	$day = $_POST['counter_day'];

	require '../connect.php';
	$result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
	$user = $result->fetch_assoc();
	$user_book = $user['book'] + $book;
	$user_level = $user['level'];
	$user_exp_next = 100 * pow(1.8, $user_level);

	$book_exp = $book * 0.1;
	$user_exp = $user['experience'] + $book_exp;
	$book_intel = 0.01 * $book;
	$user_intel = $user['intel'] + $book_intel;

	if($user_exp >= $user_exp_next){
		$user_level = $user_level + 1;
	}

	$mysql->query("UPDATE `users` SET `level`='$user_level', `book`='$user_book', `experience`='$user_exp', `intel`='$user_intel' WHERE `login`='$user_login'");

	$result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	$reviews = $result->fetch_assoc();
	if(count($reviews) == 0){
		$mysql->query("INSERT INTO `counter_review` (`login`, `month`, `day`, `book`) VALUES ('$user_login', '$month', '$day', '$book')");
	}
	else {
		$day_book = $reviews['book'] + $book;
		$mysql->query("UPDATE `counter_review` SET `book`='$day_book' WHERE (`login`='$user_login') and (`month`='$month') and (`day`='$day')");
	}

	session_start();
	unset($_SESSION['user']);
	session_destroy();

	$result = $mysql->query("SELECT * FROM `users` WHERE `login` = '$user_login'");
	$user = $result->fetch_assoc();
	session_start();
	$_SESSION['user'] = $user;
	$mysql->close();
	header('Location: ../../counter.php?day='.$day.'&month='.$month);

?>