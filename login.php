<?php 
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login Form</title>
</head>
<body>

	<form action="../controllers/LoginController.php" method="post" novalidate>
		Username: <input type="text" name="username" value="<?php echo htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
		Password: <input type="password" name="password" value="<?php echo htmlspecialchars($_SESSION['password'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
		<input type="submit" value="Login">
		<?php
			echo isset($_SESSION['globalErrMsg']) ? $_SESSION['globalErrMsg'] : "";
			echo isset($_SESSION['usernameErrMsg']) ? $_SESSION['usernameErrMsg'] : "";
			echo isset($_SESSION['passwordErrMsg']) ? $_SESSION['passwordErrMsg'] : "";
		?>
	</form>

</body>
</html>