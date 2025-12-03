<?php
// Vérifiez si le montant total est défini
if (!isset($_POST['total'])) {
    die("Montant total non défini.");
}

$total = $_POST['total'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nabab</title>
    <link rel="icon" href="images/product/S8db8129d81244cd38b52be88d4c7904bL.jpg_640x640Q90.jpg_.webp" type="image/gif" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            width: 100%;
            height: 100vh;
            background-image: linear-gradient(rgba(0,0,50,0.8),rgba(0,0,50,0.8)),url(images/product/team-fredi-8HRKoay8VJE-unsplash.jpeg);
            background-position: center;
            background-size: cover;
            position: relative;
        }
        .payment-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }
        .payment-container h2 {
            margin-top: 0;
        }
        .payment-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .payment-container button {
            width: 100%;
            padding: 10px;
            background-color: #333;
            border: none;
            border-radius: 4px;
            color: #fff;
            font-size: 16px;
        }
        .payment-container button:hover {
            background-color: #FF4400;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <h2>Paiement</h2>
        <input type="text" id="phone" placeholder="Numéro de téléphone" required>
        <input type="text" id="montant" placeholder="Montant" value="<?php echo number_format($total, 2, ',', ' '); ?> FCFA" readonly required>
        <button id="pay-button" type="button">Payer</button>
    </div>

    <script src="https://checkout.fedapay.com/v1/fedapay.js"></script>
    <script>
        // Initialiser Fedapay avec votre clé API
        Fedapay.init('https://me.fedapay.com/WifzIlDx');

        // Fonction pour gérer le paiement
        document.getElementById('pay-button').addEventListener('click', function() {
            const phoneNumber = document.getElementById('phone').value;
            const montantTotal = <?php echo $total; ?>;

            // Créer une transaction de paiement
            Fedapay.createTransaction({
                amount: montantTotal,
                currency: 'XOF',
                description: 'Paiement pour achat de produits',
                callback_url: 'http://votre-site.com/callback.php',
                customer: {
                    phone_number: phoneNumber // Utilisez le numéro de téléphone saisi par l'utilisateur
                }
            }).then(response => {
                if (response.status === 'success') {
                    // Rediriger ou afficher un message de succès
                    alert('Paiement réussi !');
                } else {
                    // Gérer les erreurs
                    alert('Erreur lors du paiement : ' + response.message);
                }
            }).catch(error => {
                console.error('Erreur :', error);
                alert('Une erreur est survenue lors du paiement.');
            });
        });
    </script>
</body>
</html>
