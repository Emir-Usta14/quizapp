<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$questions = json_decode(file_get_contents("questions.json"), true);

shuffle($questions);

$questions = array_slice($questions, 0, 10);

$score = 0;

$count = 1;

foreach($questions as $q){

    $userAnswer = $_POST["q".$count] ?? "";

    if($userAnswer == $q["answer"]){
        $score++;
    }

    $count++;
}

$username = $_SESSION["username"];

$file = "leaderboard.txt";

$currentData = "";

if(file_exists($file)){
    $currentData = file_get_contents($file);
}

$currentData .= $username . " - " . $score . "/10\n";

file_put_contents($file, $currentData);

$leaderboard = file($file);

usort($leaderboard, function($a, $b){

    preg_match('/(\d+)\/10/', $a, $scoreA);
    preg_match('/(\d+)\/10/', $b, $scoreB);

    return intval($scoreB[1]) - intval($scoreA[1]);
});
?>

<!DOCTYPE html>
<html>

<head>
    <title>Results</title>

    <style>

        body{
            background:#000;
            color:white;
            font-family:Arial;
            text-align:center;
            padding:50px;
        }

        h1{
            font-size:60px;
        }

        h2{
            margin-top:50px;
            font-size:40px;
        }

        p{
            font-size:35px;
        }

        .leaderboard{
            width:50%;
            margin:auto;
            background:#111;
            padding:30px;
            border-radius:20px;
            margin-top:30px;
        }

        .leaderboard-entry{
            font-size:24px;
            margin:15px 0;
            border-bottom:1px solid #333;
            padding-bottom:10px;
        }

        button{
            padding:18px 40px;
            font-size:22px;
            border:none;
            border-radius:12px;
            background:#2e8b57;
            color:white;
            cursor:pointer;
            margin:20px;
        }

        button:hover{
            background:#256f47;
        }

    </style>

</head>

<body>

    <h1>Quiz Complete</h1>

    <p>
        You scored <?php echo $score; ?>/10
    </p>

    <h2>Leaderboard</h2>

    <div class="leaderboard">

        <?php

        $top = 0;

        foreach($leaderboard as $entry){

            if($top >= 10){
                break;
            }

            echo "<div class='leaderboard-entry'>$entry</div>";

            $top++;
        }

        ?>

    </div>

    <a href="quiz.php">
        <button>
            Play Again
        </button>
    </a>

    <a href="index.php">
        <button>
            Return Home
        </button>
    </a>

</body>
</html>