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
        <title>Nabab</title>
        <link rel="icon" href="images/product/S8db8129d81244cd38b52be88d4c7904bL.jpg_640x640Q90.jpg_.webp" type="image/gif" />
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/tooplate-little-fashion.css">
        <style>
            .product-item {
                display: flex;
                align-items: center;
            }
            .product-item input[type="checkbox"] {
                margin-right: 10px;
            }
        </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg">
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
            <header class="site-header section-padding d-flex justify-content-center align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-10 col-12">
                            <h1>
                                <span class="d-block text-primary">Choisissez vos</span>
                                <span class="d-block text-dark">produits prédilection</span>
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
                                    <div class="product-item">
                                        <input type="checkbox" class="product-checkbox" data-price="<?php echo $prix; ?>" id="checkbox-<?php echo $row['id']; ?>">
                                        <label for="checkbox-<?php echo $row['id']; ?>">
                                            <img src="<?php echo $photo; ?>" class="img-fluid product-image" alt="<?php echo $nom; ?>">
                                        </label>
                                    </div>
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
                    </div>
                    
                    <div class="d-flex justify-content-end align-items-center mt-4">
                        <form action="payer.php" method="post" id="payment-form">
                            <input type="hidden" name="total" id="total-input" value="0">
                            <div class="d-flex justify-content-end align-items-center mt-4">
                                <span id="total-price" class="me-3">Total à payer: 0 FCFA</span>
                                <button type="submit" class="btn custom-btn">Payer</button>
                            </div>
                        </form>
                    </div>
                </div>
                <a href="contact.php" class="btn custom-btn">Contactez-nous</a>
            </section>
        </main>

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
        <script>
            $(document).ready(function() {
                // Calculer le total à payer
                function calculateTotal() {
                    let total = 0;
                    $('.product-checkbox:checked').each(function() {
                        total += parseFloat($(this).data('price'));
                    });
                    $('#total-price').text('Total à payer: ' + total.toFixed(2).replace('.', ',') + ' FCFA');
                    $('#total-input').val(total.toFixed(2)); // Mettre à jour le champ caché
                }

                // Mettre à jour le total lorsque l'état de la case à cocher change
                $('.product-checkbox').change(function() {
                    calculateTotal();
                });

                // Cochez la case à cocher lorsque l'image est cliquée
                $('.product-image').click(function(event) {
                    event.preventDefault(); // Empêche le comportement par défaut du clic
                    $(this).closest('.product-item').find('.product-checkbox').prop('checked', true).trigger('change');
                });

                // Calculer le total initial
                calculateTotal();
            });
        </script>
    </body>
</html>
