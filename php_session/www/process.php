<?php
session_start();

$username = htmlspecialchars($_POST['username'] ?? '');
$userage = htmlspecialchars($_POST['userage'] ?? '');
$theme = htmlspecialchars($_POST['theme'] ?? '');
$prize_bool = isset($_POST['prize_bool']) ? 'yes' : 'no';  
$difficulty = htmlspecialchars($_POST['difficulty'] ?? '');

$_SESSION['username'] = $username;
$_SESSION['userage'] = $userage;
$_SESSION['theme'] = $theme;
$_SESSION['prize_bool'] = $prize_bool;
$_SESSION['difficulty'] = $difficulty;

$line = $username . ";" . $userage . ";" . $theme . ";" . $prize_bool . ";" . $difficulty . "\n";

file_put_contents("data.txt", $line, FILE_APPEND);

header("Location: index.php");
exit();
?>