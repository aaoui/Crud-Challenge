<!-- student_toevoegen.php -->
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Nieuwe te laat melding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Nieuwe te laat melding toevoegen</h2>
    <form method="POST" action="student_verwerkingtoevoegen.php">
        <div class="mb-3">
            <label class="form-label">Naam</label>
            <input type="text" class="form-control" name="naam" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Klas</label>
            <input type="text" class="form-control" name="klas" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Aantal minuten te laat</label>
            <input type="number" class="form-control" name="minuten" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Reden</label>
            <input type="text" class="form-control" name="reden" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Toevoegen</button>
        <a href="student_overzicht.php" class="btn btn-secondary">Terug naar overzicht</a>
    </form>
</body>
</html>
