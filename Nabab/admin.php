<?php
// Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'base');

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Récupérer tous les biens depuis la base de données
$sql = "SELECT * FROM produit";
$result = $conn->query($sql);

if (!$result) {
    die("Error executing query: " . $conn->error);
}
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>Nabab</title>
        <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
        <link rel="icon" href="images/product/S8db8129d81244cd38b52be88d4c7904bL.jpg_640x640Q90.jpg_.webp" type="image/gif" />

        <!-- CSS FILES -->
        <link rel="preconnect" href="https://fonts.googleapis.com">

        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;300;400;700;900&display=swap" rel="stylesheet">

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link rel="stylesheet" href="css/slick.css"/>

        <link href="css/tooplate-little-fashion.css" rel="stylesheet">
<!--

Tooplate 2127 Little Fashion

https://www.tooplate.com/view/2127-little-fashion

-->
    </head>
    
    <body>

        <section class="preloader">
            <div class="spinner">
                <span class="sk-inner-circle"></span>
            </div>
        </section>
    
        <main>

        <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <a class="navbar-brand" href="index.html">
                        <strong><span>N</span>abab</strong>
                    </a>

                    <div class="d-lg-none">
                        <a href="sign-in.html" class="bi-person custom-icon me-3"></a>

                        <a href="product-detail.html" class="bi-bag custom-icon"></a>
                    </div>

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

                            <li class="nav-item">
                                <a class="nav-link" href="messagerie.php">Messageries</a>
                            </li>
                        </ul>

                        <div class="d-none d-lg-block">
                            <a href="sign-in.php" class="bi-person custom-icon me-3"></a>

                            <a href="#" class="bi-bag custom-icon"></a>
                        </div>
                    </div>
                </div>
            </nav>
            <header class="site-header section-padding d-flex justify-content-center align-items-center">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-10 col-12">
                            <h1>
                                <span class="d-block text-primary">Ajoutez de</span>
                                <span class="d-block text-dark">Nouveaux produits</span>
                            </h1>
                        </div>
                    </div>
                </div>
            </header>

            <section class="products section-padding">
                <div class="container">
                    <div class="row">
                        
                        <div class="col-12">
                            <h2 class="mb-5">Nouveaux Produits</h2>
                        </div>

                        <div class="row">
    <?php
    if ($result->num_rows > 0) {
        // Affichage des produits
        while ($row = $result->fetch_assoc()) {
            // Récupérer les données du produit
            $nom = $row['nom'];
            $prix = $row['prix'];
            $photo = $row['photo'];
    ?>
            <!-- Affichage d'un produit -->
            <div class="col-lg-4 col-12 mb-3">
                <div class="product-thumb">
                    <a href="detail.php?id=<?php echo $row['id']; ?>">
                        <img src="<?php echo $photo; ?>" class="img-fluid product-image" alt="<?php echo $nom; ?>">
                    </a>

                    <div class="product-top d-flex">
                        
                        <a href="#" class="bi-heart-fill product-icon"></a>
                    </div>

                    <div class="product-info d-flex">
                        <div>
                            <h5 class="product-title mb-0">
                                <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="product-title-link"><?php echo $nom; ?></a>
                            </h5>
                        </div>

                        <small class="product-price text-muted ms-auto"><?php echo number_format($prix, 2, ',', ' '); ?> FCFA</small>
                    </div>
                </div>
            </div>
    <?php
        }
    } else {
        echo "<p>Aucun produit disponible.</p>";
    }
    ?>
</div>

<?php
// Fermer la connexion à la base de données
$conn->close();
?>
                </div>
                <a href="ajout.php" class="btn custom-btn">Ajouter un Produit</a>
            </section>
            

        </main>

        <footer class="site-footer">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3 col-10 me-auto mb-4">
                        <h4 class="text-white mb-3"><a href="index.html">N</a>abab</h4>
                        <p class="copyright-text text-muted mt-lg-5 mb-4 mb-lg-0">Copyright © 2025 <strong>Nabab</strong></p>
                        <br>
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

        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/Headroom.js"></script>
        <script src="js/jQuery.headroom.js"></script>
        <script src="js/slick.min.js"></script>
        <script src="js/custom.js"></script>

    </body>
</html>
