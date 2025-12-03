<?php
session_start();

// Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'base');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Requête pour obtenir le nombre de messages par utilisateur
$sql = "SELECT username, COUNT(*) as message_count FROM messages GROUP BY username ORDER BY created_at DESC";
$result = $conn->query($sql);

// Stocker les résultats dans une variable
$userMessagesCount = $result->fetch_all(MYSQLI_ASSOC);

// Requête pour obtenir tous les messages
$sql = "SELECT * FROM messages ORDER BY created_at DESC";
$result = $conn->query($sql);
$messages = $result->fetch_all(MYSQLI_ASSOC);
?>

<!doctype html>
<html lang="en">
    <head>
    <link rel="icon" href="images/product/S8db8129d81244cd38b52be88d4c7904bL.jpg_640x640Q90.jpg_.webp" type="image/gif" />
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Nabab</title>
        <link rel="stylesheet" href="b.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;300;400;700;900&display=swap" rel="stylesheet">
        <style>
            .conversation {
                cursor: pointer;
            }
            .message-content {
                display: none;
            }
            .message-content.active {
                display: block;
            }
            .message-count {
                color: green;
                margin-left: 10px;
            }
            .reply-button {
                margin-top: 10px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <aside class="sidebar">
                <h2>Clients</h2>
                <div class="conversation-list">
                    <?php if (!empty($userMessagesCount)): ?>
                        <?php foreach ($userMessagesCount as $index => $user): ?>
                            <div class="conversation" data-index="<?php echo $index; ?>">
                                <div class="conversation-info">
                                    <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Aucun message trouvé.</p>
                    <?php endif; ?>
                </div>
            </aside>
            <main class="message-area">
                <div class="message-header">
                    <h3>Messages</h3>
                </div>
                <div class="message-content-wrapper">
                    <?php if (!empty($messages)): ?>
                        <?php foreach ($messages as $index => $message): ?>
                            <div class="message-content" id="message-<?php echo $index; ?>">
                                <div class="message">
                                    <div class="message-text">
                                        <p><?php echo htmlspecialchars($message['messageContent']); ?></p>
                                    </div>
                                    <div class="reply-button">
                                        <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>?phone=Re: <?php echo htmlspecialchars($message['phone']); ?>">Répondre</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </main>
        </div>

        <script>
            document.querySelectorAll('.conversation').forEach(function(conversation) {
                conversation.addEventListener('click', function() {
                    // Masquer tous les messages
                    document.querySelectorAll('.message-content').forEach(function(content) {
                        content.classList.remove('active');
                    });

                    // Afficher le message correspondant
                    const index = this.getAttribute('data-index');
                    document.getElementById('message-' + index).classList.add('active');
                });
            });
        </script>
    </body>
</html>

<?php
$conn->close();
?>
