<?php
/**
 * Page d'accueil.
 * @author Nicolas Roy
 */


// Envoie le code HTTP 503 (Service Unavailable - utile pour les robots)
header('HTTP/1.1 503 Service Temporarily Unavailable');
header('Status: 503 Service Temporarily Unavailable');
header('Retry-After: 3600'); // Réessayer dans 1 heure
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site en maintenance temporaire</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 500px;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        p {
            color: #666;
            line-height: 1.6;
        }

        .icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="icon">🔧</div>
    <h1>Site en maintenance temporaire</h1>
    <p>Nous effectuons actuellement des améliorations sur notre site.</p>
    <p><strong>Retour prévu :</strong> Aujourd'hui à 21h00</p>
    <p>Merci de votre patience !</p>
</div>
</body>
</html>
