<?php
session_start();

// Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'base');

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Récupérer l'identifiant du produit depuis l'URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    // Ajoutez d'autres champs si nécessaire

    // Mettre à jour les informations du produit dans la base de données
    $sql = "UPDATE produit SET nom = ?, prix = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdi", $nom, $prix, $id);

    if ($stmt->execute()) {
        // Rediriger vers la page de détails du produit
        header("Location: detail.php?id=$id");
        exit();
    } else {
        $error = "Erreur lors de la mise à jour du produit.";
    }
} else {
    // Récupérer les détails actuels du produit
    $sql = "SELECT * FROM produit WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nom = $row['nom'];
        $prix = $row['prix'];
        // Ajoutez d'autres champs si nécessaire
    } else {
        die("Produit non trouvé.");
    }
}

// Fermer la connexion à la base de données
$conn->close();
?>

<!doctype html>
<html lang="en">
    <head>
    <link rel="icon" href="images/product/S8db8129d81244cd38b52be88d4c7904bL.jpg_640x640Q90.jpg_.webp" type="image/gif" />
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Modifier Produit - Nabab</title>
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/tooplate-little-fashion.css">
    </head>
    <body>
        <nav class="navbar navbar-expand-lg">
            <!-- Navbar content here -->
        </nav>

        <main>
            <section class="contact section-padding">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <form class="contact-form me-lg-5 pe-lg-3" action="modifier.php?id=<?php echo $id; ?>" method="POST">
                                <div class="form-floating">
                                    <input type="text" name="nom" value="<?php echo htmlspecialchars($nom); ?>" class="form-control" required>
                                    <label for="nom">Nom</label>
                                </div>
                                <div class="form-floating my-4">
                                    <input type="text" name="prix" value="<?php echo htmlspecialchars($prix); ?>" class="form-control" required>
                                    <label for="prix">Prix</label>
                                </div>
                                <!-- Ajoutez d'autres champs si nécessaire -->
                                <div class="col-lg-5 col-6">
                                    <button type="submit" class="form-control">Modifier</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <!-- Footer content here -->
        </footer>

        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
    </body>
</html>
