<?php
// Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'base');

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Récupérer l'identifiant du produit depuis l'URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Requête pour supprimer le produit
$sql = "DELETE FROM produit WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Rediriger vers la page des produits ou la page d'accueil après la suppression
    header("Location: admin.php"); // Changez cela selon la page où vous souhaitez rediriger
    exit();
} else {
    echo "Erreur lors de la suppression du produit.";
}

// Fermer la connexion à la base de données
$conn->close();
?>
