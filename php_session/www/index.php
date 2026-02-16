<?php session_start(); ?>
<?php if(isset($_SESSION['username'])): ?>
    <p>Данные из сессии:</p>
    <ul>
        <li>Имя: <?= $_SESSION['username'] ?></li>
		<li>Имя: <?= $_SESSION['userage'] ?></li>
		<li>Имя: <?= $_SESSION['theme'] ?></li>
		<li>Имя: <?= $_SESSION['prize_bool'] ?></li>
		<li>Имя: <?= $_SESSION['difficulty'] ?></li>		
    </ul>
<?php else: ?>
    <p>Данных пока нет.</p>
<?php endif; ?>

<a href="form.html">Заполнить форму</a> |
<a href="view.php">Посмотреть все данные</a>
