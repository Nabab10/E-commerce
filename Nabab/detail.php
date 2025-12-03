<?php
// Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'base');

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Récupérer l'identifiant du produit depuis l'URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Requête pour obtenir les détails du produit
$sql = "SELECT * FROM produit WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $nom = $row['nom'];
    $prix = $row['prix'];
    $photo = $row['photo'];
    
} else {
    die("Produit non trouvé.");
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
        <title>Nabab</title>
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/tooplate-little-fashion.css">
        <style>
            .product-image-small {
                width: 80%; /* Ajustez la largeur selon vos besoins */
                height: auto; /* Conserve les proportions de l'image */
            }
        </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg">
            <!-- Navbar content here -->
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand" href="index.html">
                    <strong><span>N</span>abab</strong>
                </a>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="propos.php">A propos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="produit.php">Produits</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="faq.php">FAQs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contacts</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main>
            <section class="product-detail section-padding">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <img src="<?php echo $photo; ?>" class="img-fluid product-image-small" alt="<?php echo $nom; ?>">
                        </div>
                        <div class="col-lg-6 col-12">
                            <h2><?php echo $nom; ?></h2>
                            <p class="product-price"><?php echo number_format($prix, 2, ',', ' '); ?> FCFA</p>
                            
                            <!-- Boutons Modifier et Supprimer -->
                            <div class="d-flex justify-content-start mt-3">
                                <a href="modifier.php?id=<?php echo $id; ?>" class="btn btn-primary me-2">Modifier</a>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">Supprimer</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Modal de confirmation de suppression -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Êtes-vous sûr de vouloir supprimer ce produit ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <a href="delete.php?id=<?php echo $id; ?>" class="btn btn-danger">Supprimer</a>
                    </div>
                </div>
            </div>
        </div>

        <footer class="site-footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-10 me-auto mb-4">
                        <h4 class="text-white mb-3"><a href="index.html">N</a>abab</h4>
                        <p class="copyright-text text-muted mt-lg-5 mb-4 mb-lg-0">Copyright © 2025 <strong>Nabab</strong></p>
                    </div>
                    <div class="col-lg-5 col-8">
                        <h5 class="text-white mb-3">Plan</h5>
                        <ul class="footer-menu d-flex flex-wrap">
                            <li class="footer-menu-item"><a href="about.html" class="footer-menu-link">A propos</a></li>
                            <li class="footer-menu-item"><a href="#" class="footer-menu-link">Produits</a></li>
                            <li class="footer-menu-item"><a href="#" class="footer-menu-link">Heureux</a></li>
                            <li class="footer-menu-item"><a href="#" class="footer-menu-link">FAQs</a></li>
                            <li class="footer-menu-item"><a href="#" class="footer-menu-link">Contacts</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-4">
                        <h5 class="text-white mb-3">Social</h5>
                        <ul class="social-icon">
                            <li><a href="#" class="social-icon-link bi-youtube"></a></li>
                            <li><a href="#" class="social-icon-link bi-whatsapp"></a></li>
                            <li><a href="#" class="social-icon-link bi-instagram"></a></li>
                            <li><a href="#" class="social-icon-link bi-skype"></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>

        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
    </body>
</html>
