<?php
session_start();

$username = htmlspecialchars($_POST['username']);
$userage = htmlspecialchars($_POST['userage'] ?? '');
$theme = htmlspecialchars($_POST['theme'] ?? '');
$prize_bool = htmlspecialchars($_POST['prize_bool'] ?? '');
$difficulty = htmlspecialchars($_POST['difficulty'] ?? '');

$_SESSION['username'] = $username;
$_SESSION['userage'] = $userage;
$_SESSION['theme'] = $theme;
$_SESSION['prize_bool'] = $prize_bool;
$_SESSION['difficulty'] = $difficulty;

header("Location: index.php");
exit();
