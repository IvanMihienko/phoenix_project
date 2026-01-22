<?php 
	require "session_init.php";
	require "validate.php";
	require "csrf.php";
	
	// Проверка CSRF токена
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$token = $_POST['csrf_token'] ?? '';
		if (!validateCsrfToken($token)) {
			header('Location: ../reg.php?login_false=security');
			exit();
		}
	}
	
	// Валидация входных данных
	$user_mail = validateInput($_POST['user_mail'] ?? '', 'email');
	$user_name = validateInput($_POST['user_name'] ?? '', 'string');
	$user_surname = validateInput($_POST['user_surname'] ?? '', 'string');
	$user_login = validateInput($_POST['user_login'] ?? '', 'string');
	$user_male = validateInput($_POST['user_male'] ?? '', 'string');
	$user_phone = validateInput($_POST['user_phone'] ?? '', 'string');
	$user_telegram = validateInput($_POST['user_telegram'] ?? '', 'string');
	$user_password = $_POST['user_password'] ?? '';
	
	// Проверка обязательных полей
	if (!$user_mail || !$user_name || !$user_surname || !$user_login || empty($user_password)) {
		header('Location: ../reg.php?login_false=validation');
		exit();
	}
	
	// Обработка telegram (удаление @ если есть)
	$first_telegram = mb_substr($user_telegram, 0, 1);
	if ($first_telegram == '@') {
		$user_telegram = mb_substr($user_telegram, 1);
	}

	require "connect.php";
	
	// Проверка существования email с использованием prepared statement
	$stmt = $mysql->prepare("SELECT * FROM `users` WHERE `email` = ? LIMIT 1");
	if (!$stmt) {
		error_log("Prepare failed: " . $mysql->error);
		header('Location: ../reg.php?login_false=error');
		exit();
	}
	
	$stmt->bind_param("s", $user_mail);
	$stmt->execute();
	$result = $stmt->get_result();
	$existing_email = $result->fetch_assoc();
	$stmt->close();
	
	if (!empty($existing_email)) {
		// Email уже существует
		$mysql->close();
		header('Location: ../reg.php?login_false=email');
		exit();
	}
	
	// Проверка существования логина
	$stmt = $mysql->prepare("SELECT * FROM `users` WHERE `login` = ? LIMIT 1");
	if (!$stmt) {
		error_log("Prepare failed: " . $mysql->error);
		header('Location: ../reg.php?login_false=error');
		exit();
	}
	
	$stmt->bind_param("s", $user_login);
	$stmt->execute();
	$result = $stmt->get_result();
	$existing_login = $result->fetch_assoc();
	$stmt->close();
	
	if (!empty($existing_login)) {
		// Логин уже занят
		$mysql->close();
		header('Location: ../reg.php?login_false=login');
		exit();
	}
	
	// Все проверки пройдены, создаем нового пользователя
	// Вставка нового пользователя
	$stmt = $mysql->prepare("INSERT INTO `users` (`email`, `password`, `name`, `surname`, `login`, `male`, `phone`, `telegram`, `captain`, `status`, `active`, `level`, `experience`, `hearts`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, '', 'Игрок', 1, 1, 0, 3)");
	if (!$stmt) {
		error_log("Prepare failed: " . $mysql->error);
		header('Location: ../reg.php?login_false=error');
		exit();
	}
	
	$stmt->bind_param("ssssssss", $user_mail, $user_password, $user_name, $user_surname, $user_login, $user_male, $user_phone, $user_telegram);
	$stmt->execute();
	$stmt->close();
	
	// Регистрация успешна
	$mysql->close();
	header('Location: ../');
	exit();

?>