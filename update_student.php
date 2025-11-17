<?php
require 'crudconnect.php';

// Controleer of er een ID is opgegeven via GET
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ophalen van de studentgegevens
    $sql = "SELECT * FROM student WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    if (!$student) {
        echo "Student niet gevonden.";
        exit();
    }
} else {
    echo "Geen student ID opgegeven.";
    exit();
}

// Als formulier is verstuurd (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $naam = $_POST['naam'];
    $klas = $_POST['klas'];
    $minuten = $_POST['minuten'];
    $reden = $_POST['reden'];

    // Update de gegevens
    $sql = "UPDATE student SET Naam = ?, Klas = ?, `Aantal minuten te laat` = ?, Reden = ? WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $naam, $klas, $minuten, $reden, $id);
    $stmt->execute();

    header("Location: student_overzicht.php"); // ← pas aan als jouw overzicht anders heet
    exit();
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Student bewerken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1>Student bewerken</h1>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Naam</label>
            <input type="text" name="naam" class="form-control" value="<?= htmlspecialchars($student['Naam']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Klas</label>
            <input type="text" name="klas" class="form-control" value="<?= htmlspecialchars($student['Klas']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Aantal minuten te laat</label>
            <input type="number" name="minuten" class="form-control" value="<?= htmlspecialchars($student['Aantal minuten te laat']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Reden</label>
            <input type="text" name="reden" class="form-control" value="<?= htmlspecialchars($student['Reden']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="student_overzicht.php" class="btn btn-secondary">Annuleren</a>
    </form>

</body>
</html>
