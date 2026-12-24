
<?php
$host = "mysql";
$dbname = "ismotest";
$username = "root";
$password = "123456";

try {
    // Connexion à MySQL avec PDO
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les stagiaires
    $sql = "SELECT * FROM stagaires";
    $stmt = $pdo->query($sql);
    $stagiaires = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des stagiaires</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #333;
            color: white;
        }
    </style>
</head>
<body>

<h1>Liste des stagiaires</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
    </tr>

    <?php if (count($stagiaires) > 0): ?>

        <?php foreach ($stagiaires as $stagiaire): ?>
            <tr>
                <td><?= htmlspecialchars($stagiaire['id']) ?></td>
                <td><?= htmlspecialchars($stagiaire['nom']) ?></td>
                <td><?= htmlspecialchars($stagiaire['prenom']) ?></td>
                <td><?= htmlspecialchars($stagiaire['email'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>

    <?php else: ?>
        <tr>
            <td colspan="4">Aucun stagiaire trouvé.</td>
        </tr>
    <?php endif; ?>

</table>

</body>
</html>
