<?php include 'crudconnect.php'; ?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Studentenoverzicht</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">



    <h1 class="mb-4">Overzicht van te laat gekomen studenten</h1>

<a href="student_toevoegen.php" class="btn btn-success mb-3"> Nieuwe telaatmelding</a>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Naam</th>
            <th>Klas</th>
            <th>Minuten te laat</th>
            <th>Reden</th>
            <th>Student ID</th>
            <th>Acties</th> <!-- Nieuwe kolom -->
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM student";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["Naam"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["Klas"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["Aantal minuten te laat"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["Reden"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["student_id"]) . "</td>";
                echo "<td>
                        <a href='update_student.php?id=" . $row["student_id"] . "' class='btn btn-warning btn-sm'> Update</a>
                        <a href='verwijder_student.php?id=" . $row["student_id"] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Weet je zeker dat je deze student wilt verwijderen?');\"> Verwijder</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Geen studenten gevonden</td></tr>";
        }

        $conn->close();
        ?>
    </tbody>
</table>


</body>
</html>
