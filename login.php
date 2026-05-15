<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $users = json_decode(file_get_contents("users.json"), true);

    if ($users) {

        foreach ($users as $user) {

            if (
                $user["username"] === $username &&
                $user["password"] === $password
            ) {

                $_SESSION["username"] = $username;
                $_SESSION["is_admin"] = $user["is_admin"];

                header("Location: quiz.php");
                exit();
            }
        }
    }

    $error = "Invalid username or password";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Sign In</h1>

<form action="login.php" method="POST">

<input
type="text"
name="username"
placeholder="Username"
required
>

<br><br>

<input
type="password"
name="password"
placeholder="Password"
required
>

<br><br>

<button type="submit">
Sign In
</button>

</form>

<p style="color:red;">
<?php echo $error; ?>
</p>

<br>

<a href="signup.php">
<button>
Create Account
</button>
</a>

</div>

</body>
</html>