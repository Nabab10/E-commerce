<?php
// Connexion à la base de données
$servername = "localhost"; // Nom d'hôte
$username = "root"; // Nom d'utilisateur
$password = ""; // Mot de passe
$dbname = "base"; // Nom de la base de données

// Connexion avec gestion d'erreur
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Suppression d'un produit
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $delete_sql = "DELETE FROM produit WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $id);
    $stmt->close();
}

// Récupération des produits depuis la base de données
$sql = "SELECT * FROM produit";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Produits</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Liste des Produits</h1>
        <table class="product-table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['nom'] . "</td>";
                        echo "<td>" . number_format($row['prix'], 2, ',', ' ') . " €</td>";
                        echo "<td><img src='" . $row['photo'] . "' alt='" . $row['nom'] . "' class='product-image'></td>";
                        echo "<td><a href='?delete=" . $row['id'] . "' class='delete-btn'>Supprimer</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>Aucun produit disponible</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
// Fermer la connexion à la base de données
$conn->close();
?>
