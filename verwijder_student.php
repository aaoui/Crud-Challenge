<?php
require 'crudconnect.php'; // Verbindt met je database

// Controleer of er een ID is meegegeven in de URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Bereid de DELETE-query veilig voor
    $sql = "DELETE FROM student WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id); // 'i' staat voor integer
    $stmt->execute();

    // Terug naar overzichtspagina
    header("Location: student_overzicht.php"); // ← pas aan naar de naam van je hoofdpagina
    exit();
} else {
    echo "Geen student ID opgegeven.";
}
?>
