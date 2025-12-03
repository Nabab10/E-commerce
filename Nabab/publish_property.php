<?php
// Connexion à la base de données
$servername = "localhost"; // Nom d'hôte, généralement localhost
$username = "root"; // Nom d'utilisateur de la base de données
$password = ""; // Mot de passe de la base de données
$dbname = "base"; // Nom de la base de données

// Connexion avec gestion d'erreur
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Vérification si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données du formulaire
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    
    // Vérification si un fichier a été téléchargé
    if (isset($_FILES['subject']) && $_FILES['subject']['error'] == 0) {
        $photo = $_FILES['subject'];
        $photo_name = $photo['name'];
        $photo_tmp_name = $photo['tmp_name'];
        $photo_size = $photo['size'];
        $photo_type = $photo['type'];

        // Définir le répertoire de destination pour la photo
        $upload_dir = 'uploads/';
        
        // Vérifier si le répertoire existe, sinon, le créer
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Créer un chemin pour le fichier photo
        $photo_path = $upload_dir . basename($photo_name);

        // Vérification de la taille du fichier (max 5MB)
        if ($photo_size <= 5000000) { // 5MB max
            // Déplacer le fichier téléchargé vers le répertoire
            if (move_uploaded_file($photo_tmp_name, $photo_path)) {
                // Préparer la requête SQL avec des paramètres pour éviter les injections SQL
                $stmt = $conn->prepare("INSERT INTO produit (nom, prix, photo) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $nom, $prix, $photo_path); // "sss" pour 3 chaînes de caractères

                // Exécuter la requête
                if ($stmt->execute()) {
                    header("Location: admin.php"); // Rediriger après succès
                } else {
                    echo "Erreur lors de l'insertion dans la base de données: " . $stmt->error;
                }

                // Fermer la requête préparée
                $stmt->close();
            } else {
                echo "Erreur lors du téléchargement de l'image.";
            }
        } else {
            echo "La taille de l'image dépasse la limite autorisée (5MB).";
        }
    } else {
        // Affichage du message d'erreur si le fichier n'a pas été téléchargé
        echo "Veuillez télécharger une photo. Erreur de fichier : " . (isset($_FILES['subject']) ? $_FILES['subject']['error'] : 'Aucun fichier sélectionné.');
    }
}

// Fermer la connexion à la base de données
$conn->close();
?>
