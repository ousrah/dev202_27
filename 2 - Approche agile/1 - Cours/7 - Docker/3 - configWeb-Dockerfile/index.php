<?php

$host = "mysqldb";
$dbname = "ismo";
$user = "root";
$password = "123456";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    $stmt = $pdo->query("SELECT * FROM stagiaire");
    $stagiaires = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>ISMO</title>
</head>
<body>

    <h1>Liste des stagiaires</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Filière</th>
        </tr>

        <?php foreach ($stagiaires as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= htmlspecialchars($s['nom']) ?></td>
                <td><?= htmlspecialchars($s['prenom']) ?></td>
                <td><?= htmlspecialchars($s['filiere']) ?></td>
            </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>