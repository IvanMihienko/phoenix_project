<?php 
	require "session_init.php";
	require "validate.php";
	require "csrf.php";
	
	// Проверка CSRF токена
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$token = $_POST['csrf_token'] ?? '';
		if (!validateCsrfToken($token)) {
			header('Location: ../index.php?login_false=security');
			exit();
		}
	}
	
	// Валидация входных данных
	$user_mail = validateInput($_POST['user_mail'] ?? '', 'email');
	$user_password = $_POST['user_password'] ?? '';
	
	if (!$user_mail) {
		header('Location: ../index.php?login_false=email');
		exit();
	}
	
	if (empty($user_password)) {
		header('Location: ../index.php?login_false=password');
		exit();
	}

	require "connect.php";
	
	// Поиск пользователя по email с использованием prepared statement
	$stmt = $mysql->prepare("SELECT * FROM `users` WHERE `email` = ? LIMIT 1");
	if (!$stmt) {
		error_log("Prepare failed: " . $mysql->error);
		header('Location: ../index.php?login_false=error');
		exit();
	}
	
	$stmt->bind_param("s", $user_mail);
	$stmt->execute();
	$result = $stmt->get_result();
	$user = $result->fetch_assoc();
	$stmt->close();
	
	if (empty($user)) {
		header('Location: ../index.php?login_false=email');
		exit();
	}
	
	// Проверка активности пользователя
	if ($user['active'] == 0) {
		header('Location: ../index.php?login_false=active');
		exit();
	}
	
	// Проверка пароля (простое сравнение)
	if ($user['password'] !== $user_password) {
		header('Location: ../index.php?login_false=password');
		exit();
	}
	
	// Успешная авторизация
	// Удаляем пароль из данных пользователя перед сохранением в сессию
	unset($user['password']);
	$_SESSION['user'] = $user;
	
	$mysql->close();
	header('Location: ../index.php');
	exit();

?>