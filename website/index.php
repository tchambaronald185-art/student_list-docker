<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Étudiants - CCNTechnologies</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; text-align: center; padding: 40px; }
        h1 { color: #333; }
        table { margin: auto; border-collapse: collapse; background: white; }
        th, td { padding: 12px 20px; border: 1px solid #ccc; }
        th { background: #4CAF50; color: white; }
        button { padding: 10px 20px; background: #008CBA; color: white; border: none; cursor: pointer; font-size: 16px; border-radius: 5px; }
        button:hover { background: #005f7a; }
    </style>
</head>
<body>
    <h1>🎓 CCNTechnologies - Liste des Étudiants</h1>
    <form method="POST">
        <button type="submit">📋 Lister les étudiants</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = getenv('USERNAME') ?: 'toto';
        $password = getenv('PASSWORD') ?: 'python';
        $url = 'http://api:5000/ccntechnologies/api/v1.0/get_student_ages';

        $context = stream_context_create([
            'http' => [
                'header' => 'Authorization: Basic ' . base64_encode("$username:$password")
            ]
        ]);

        $response = file_get_contents($url, false, $context);

        if ($response === false) {
            echo "<p style='color:red;'>❌ Impossible de contacter l'API</p>";
        } else {
            $data = json_decode($response, true);
            echo "<br><table>";
            echo "<tr><th>Nom</th><th>Âge</th></tr>";
            foreach ($data['student_ages'] as $name => $age) {
                echo "<tr><td>$name</td><td>$age</td></tr>";
            }
            echo "</table>";
        }
    }
    ?>
</body>
</html>