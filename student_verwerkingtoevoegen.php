<?php
include 'crudconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $naam = $conn->real_escape_string($_POST['naam']);
    $klas = $conn->real_escape_string($_POST['klas']);
    $minuten = (int) $_POST['minuten'];
    $reden = $conn->real_escape_string($_POST['reden']);

    $sql = "INSERT INTO student (Naam, Klas, `Aantal minuten te laat`, Reden) 
            VALUES ('$naam', '$klas', $minuten, '$reden')";

    if ($conn->query($sql) === TRUE) {
        // Redirect terug naar overzicht na toevoegen
        header("Location: student_overzicht.php?message=toegevoegd");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Fout bij toevoegen: " . $conn->error . "</div>";
        echo "<a href='student_toevoegen.php' class='btn btn-primary'>Probeer opnieuw</a>";
    }

    $conn->close();
} else {
    echo "Ongeldige toegang.";
}
?>
