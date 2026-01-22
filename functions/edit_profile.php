<?php
	require "session_init.php";
	require "validate.php";
	require "csrf.php";
	
	// Проверка CSRF токена
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$token = $_POST['csrf_token'] ?? '';
		if (!validateCsrfToken($token)) {
			header('Location: ../profile_edit.php?error=security');
			exit();
		}
	}
	
	// Валидация входных данных
	$user_status = validateInput($_POST['user_status'] ?? '', 'string');
	$user_active = validateInput($_POST['user_active'] ?? '', 'int');
	$user_name = validateInput($_POST['user_name'] ?? '', 'string');
	$user_surname = validateInput($_POST['user_surname'] ?? '', 'string');
	$user_male = validateInput($_POST['user_male'] ?? '', 'string');
	$user_phone = validateInput($_POST['user_phone'] ?? '', 'string');
	$user_telegram = validateInput($_POST['user_telegram'] ?? '', 'string');
	$user_captain = validateInput($_POST['user_captain'] ?? '', 'string');
	$user_login = validateInput($_POST['user_login'] ?? '', 'string');
	
	// Проверка обязательных полей
	if (empty($user_login) || empty($user_name) || empty($user_surname)) {
		header('Location: ../profile_edit.php?error=validation');
		exit();
	}
	
	// Обработка telegram (удаление @ если есть)
	$first_telegram = mb_substr($user_telegram, 0, 1);
	if ($first_telegram == '@') {
		$user_telegram = mb_substr($user_telegram, 1);
	}

	require "connect.php";
	
	// Проверка загрузки файла
	$has_file = isset($_FILES['user_photo']) && $_FILES['user_photo']['error'] !== UPLOAD_ERR_NO_FILE;
	
	if (!$has_file) {
		// Обновление без фото
		$stmt = $mysql->prepare("UPDATE `users` SET `status`=?, `active`=?, `name`=?, `surname`=?, `male`=?, `phone`=?, `telegram`=?, `captain`=? WHERE `login`=?");
		if (!$stmt) {
			error_log("Prepare failed: " . $mysql->error);
			header('Location: ../profile_edit.php?error=database');
			exit();
		}
		
		$stmt->bind_param("sisssssss", $user_status, $user_active, $user_name, $user_surname, $user_male, $user_phone, $user_telegram, $user_captain, $user_login);
		$stmt->execute();
		$stmt->close();
	} else {
		// Обработка загрузки файла
		$file = $_FILES['user_photo'];
		
		// Проверка ошибки загрузки
		if ($file['error'] !== UPLOAD_ERR_OK) {
			header('Location: ../profile_edit.php?error=upload');
			exit();
		}
		
		// Проверка размера (5MB)
		$max_size = 5 * 1024 * 1024;
		if ($file['size'] > $max_size) {
			header('Location: ../profile_edit.php?error=size');
			exit();
		}
		
		// Проверка типа файла
		$allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
		$finfo = finfo_open(FILEINFO_MIME_TYPE);
		$mime_type = finfo_file($finfo, $file['tmp_name']);
		finfo_close($finfo);
		
		if (!in_array($mime_type, $allowed_types)) {
			header('Location: ../profile_edit.php?error=type');
			exit();
		}
		
		// Получаем старое фото
		$stmt = $mysql->prepare("SELECT `photo` FROM `users` WHERE `login` = ?");
		if (!$stmt) {
			error_log("Prepare failed: " . $mysql->error);
			header('Location: ../profile_edit.php?error=database');
			exit();
		}
		
		$stmt->bind_param("s", $user_login);
		$stmt->execute();
		$result = $stmt->get_result();
		$user3 = $result->fetch_assoc();
		$stmt->close();
		
		if (!empty($user3) && !empty($user3['photo'])) {
			// Удаляем старое фото
			$old_photo_path = '../img/uploads/' . $user3['photo'];
			if (file_exists($old_photo_path)) {
				unlink($old_photo_path);
			}
		}
		
		// Генерация безопасного имени файла
		$extension_map = [
			'image/jpeg' => 'jpg',
			'image/png' => 'png',
			'image/gif' => 'gif',
			'image/webp' => 'webp'
		];
		$extension = $extension_map[$mime_type] ?? 'jpg';
		$safe_login = preg_replace('/[^a-zA-Z0-9_-]/', '', $user_login);
		$new_filename = $safe_login . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
		$upload_path = '../img/uploads/' . $new_filename;
		
		// Перемещение файла
		if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
			header('Location: ../profile_edit.php?error=move');
			exit();
		}
		
		// Установка прав доступа
		chmod($upload_path, 0644);
		
		// Обновление с фото
		$stmt = $mysql->prepare("UPDATE `users` SET `photo`=?, `status`=?, `active`=?, `name`=?, `surname`=?, `male`=?, `phone`=?, `telegram`=?, `captain`=? WHERE `login`=?");
		if (!$stmt) {
			error_log("Prepare failed: " . $mysql->error);
			header('Location: ../profile_edit.php?error=database');
			exit();
		}
		
		$stmt->bind_param("ssisssssss", $new_filename, $user_status, $user_active, $user_name, $user_surname, $user_male, $user_phone, $user_telegram, $user_captain, $user_login);
		$stmt->execute();
		$stmt->close();
	}
	
	// Обновление сессии (без уничтожения)
	$user_now = $_SESSION['user']['login'] ?? $user_login;
	$stmt = $mysql->prepare("SELECT * FROM `users` WHERE `login` = ?");
	if (!$stmt) {
		error_log("Prepare failed: " . $mysql->error);
		$mysql->close();
		header('Location: ../profile.php?login=' . $user_login);
		exit();
	}
	
	$stmt->bind_param("s", $user_now);
	$stmt->execute();
	$result = $stmt->get_result();
	$user = $result->fetch_assoc();
	$stmt->close();
	
	if (!empty($user)) {
		// Удаляем пароль из данных перед сохранением в сессию
		unset($user['password']);
		$_SESSION['user'] = $user;
	}
	
	$mysql->close();
	header('Location: ../profile.php?login=' . $user_login);
	exit();

?>