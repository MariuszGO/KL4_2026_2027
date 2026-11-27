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

$id = $_GET['id'];

$zapytanie = "SELECT * FROM dane WHERE id=$id";

$wynik = mysqli_query($conn,$zapytanie);

while($dane_do_formularza = mysqli_fetch_array($wynik))
{
$imie = $dane_do_formularza['imie']; 
$nazwisko = $dane_do_formularza['nazwisko'];
$wiek = $dane_do_formularza['wiek'];  
}

?>
    <form action="edycja_wysylanie.php" method="post">
        <input type="number" name="id" value=<?php echo $id ?> hidden>
        <label for="imie">Podaj imie: </label>
        <input type="text" id="imie" name="imie" value="<?php echo $imie ?>"><br>
        <label for="nazwisko">Podaj nazwisko: </label>
        <input type="text" id="nazwisko" name="nazwisko" value="<?php echo $nazwisko ?>"><br>
        <label for="wiek">Podaj wiek: </label>
        <input type="number" id="wiek" name="wiek" value="<?php echo $wiek ?>"><br>
        <button type="submit">Zmień dane ucznia</button>
    </form>


<?php


//header("Location: index.php");


?>


</main>
<footer><p>Autor strony: PESEL &copy; </p></footer>
    



</body>
</html>