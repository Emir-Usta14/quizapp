<?php

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $users = json_decode(
        file_get_contents("users.json"),
        true
    );

    if (!$users) {
        $users = [];
    }

    $userExists = false;

    foreach ($users as $user) {

        if (
            strtolower($user["username"]) ==
            strtolower($username)
        ) {

            $userExists = true;
            break;
        }
    }

    if ($userExists) {

        $error = "Username already exists.";

    } else {

        $users[] = [
            "username" => $username,
            "password" => $password,
            "is_admin" => false
        ];

        file_put_contents(
            "users.json",
            json_encode($users, JSON_PRETTY_PRINT)
        );

        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Create Account</h1>

<form method="POST" action="signup.php">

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
Create Account
</button>

</form>

<br>

<p style="color:red;">
<?php echo $error; ?>
</p>

<br>

<a href="login.php">
<button>
Already Have Account?
</button>
</a>

</div>

</body>
</html>