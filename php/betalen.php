<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Controleer of betaling is bevestigd
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bevestig_betaling'])) {
    ?>
    <!DOCTYPE html>
    <html lang="nl">
    <head>
        <meta charset="UTF-8">
        <title>Betaling voltooid</title>
        <style>
            confirm {
                margin-top: 22px;
                display: flex;
                flex-direction: column; /* stack vertically */
                align-items: center;    /* center horizontally */
                gap: 16px;
                padding-top: 14px;
                border-top: 1px dashed rgba(255,255,255,0.04);
            }

            body {
                font-family: 'Segoe UI', Arial, sans-serif;
                background: linear-gradient(135deg, #0a0a0a, #2e2e2e);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100vh;
                margin: 0;
            }

            .card {
                background: #1c1c1c;
                padding: 40px 60px;
                border-radius: 20px;
                box-shadow: 0 0 25px rgba(0, 0, 0, 0.6);
                text-align: center;
                animation: fadeIn 0.7s ease-in-out;
            }
            h2 {
                color: #4CAF50;
                font-size: 28px;
                margin-bottom: 15px;
            }
            p {
                font-size: 16px;
                opacity: 0.8;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: scale(0.9); }
                to { opacity: 1; transform: scale(1); }
            }

        </style>
        <script>
            setTimeout(function() {
                window.location.href = "../index.php?page=reserveren";
            }, 3000);
        </script>
    </head>
    <body>
    <div class="card">
        <h2>Betaling voltooid ✅</h2>
        <p>Je wordt binnen 3 seconden doorgestuurd...</p>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// ✅ Correcte include naar jouw bestand
include '../includes/betalen.inc.php';
