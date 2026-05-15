<?php
$scores = json_decode(file_get_contents("scores.json"), true);

if (!$scores) {
    $scores = [];
}

usort($scores, function ($a, $b) {
    return $b["score"] - $a["score"];
});
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leaderboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Leaderboard</h1>

<table>

<tr>
    <th>Rank</th>
    <th>Username</th>
    <th>Score</th>
</tr>

<?php foreach ($scores as $index => $player): ?>

<tr>
    <td><?php echo $index + 1; ?></td>
    <td><?php echo $player["username"]; ?></td>
    <td><?php echo $player["score"]; ?>/10</td>
</tr>

<?php endforeach; ?>

</table>

<br>

<a href="quiz.php">
    <button>
        Play Again
    </button>
</a>

<br><br>

<a href="index.php">
    <button>
        Return To Menu
    </button>
</a>

</div>

</body>
</html>