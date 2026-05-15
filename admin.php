<?php
session_start();

if (!$_SESSION["is_admin"]) {
    die("Access Denied");
}

$users = json_decode(file_get_contents("users.json"), true);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Admin Dashboard</h1>

<h2>Registered Users</h2>

<?php foreach($users as $user): ?>

<div class="question-box">

<p>
<?php echo $user["username"]; ?>
</p>

</div>

<br>

<?php endforeach; ?>

</div>

</body>
</html>