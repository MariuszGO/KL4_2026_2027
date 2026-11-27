<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dane uczniów</title>
    <link rel="stylesheet" href="uczniowie.css">
</head>
<body>
<header><h1>Dane o uczniach</h1></header>
<nav>
    <a href="index.php"> Strona główna</a>
    <a href="wstawianie.html"> Dodaj ucznia </a>
</nav>
<main>

<?php

require_once('polaczenie.php');

$id = $_POST['id'];
$imie = $_POST['imie'];
$nazwisko = $_POST['nazwisko'];
$wiek = $_POST['wiek'];

$zap = "UPDATE `dane` SET `imie`='$imie',`nazwisko`='$nazwisko',`wiek`=$wiek WHERE id=$id";

mysqli_query($conn,$zap);

header("Location: index.php");


?>


</main>
<footer><p>Autor strony: PESEL &copy; </p></footer>
    



</body>
</html>