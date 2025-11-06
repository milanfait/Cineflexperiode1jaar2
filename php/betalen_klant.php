<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "../connection/connection.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Controleer of betaling is bevestigd (wanneer het formulier is ingediend)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bevestig_betaling'])) {
    $user_id_betaald = $_SESSION['temp_user_id'] ?? null;
    $voorstelling_id_betaald = $_SESSION['temp_voorstelling_id'] ?? null;
    $selected_seats_array = $_SESSION['temp_selected_seats'] ?? [];

    if (!$user_id_betaald || !$voorstelling_id_betaald || empty($selected_seats_array)) {
        header("Location: ../index.php?page=fout&error=Betaling_OK_maar_Data_FAALDE");
        exit;
    }

    try {
        $pdo->beginTransaction();
        $status_definitief = $pdo->query("SELECT id FROM statusreserveer WHERE status='gereserveerd'")->fetchColumn();
        $status_tijdelijk  = $pdo->query("SELECT id FROM statusreserveer WHERE status='Tijdelijk'")->fetchColumn();

        if (!$status_definitief || !$status_tijdelijk) {
            throw new Exception("Status ID's niet gevonden in de database.");
        }

        $seat_placeholders = implode(',', array_fill(0, count($selected_seats_array), '?'));

        $update_sql = "
            UPDATE gereserveerd
            SET statusID = ?
            WHERE 
                user_id = ?
                AND voorstelling_id = ?
                AND statusID = ?
                AND stoel_id IN ({$seat_placeholders})
        ";

        $update_stmt = $pdo->prepare($update_sql);
        $base_params = [
            $status_definitief,
            $user_id_betaald,
            $voorstelling_id_betaald,
            $status_tijdelijk
        ];

        $final_params = array_merge($base_params, $selected_seats_array);

        $update_stmt->execute($final_params);

        $pdo->commit();

        unset($_SESSION['temp_user_id']);
        unset($_SESSION['temp_voorstelling_id']);
        unset($_SESSION['temp_selected_seats']);

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Fout bij status update: " . $e->getMessage());
        header("Location: ../index.php?page=fout&error=Status_update_mislukt");
        exit;
    }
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
                window.location.href = "../index.php?page=home";
            }, 3000);
        </script>
    </head>
    <body>
    <div class="card">
        <h2>Betaling voltooid ✅</h2>
        <p>Je stoelen zijn nu definitief gereserveerd.</p>
        <p>Je wordt binnen 3 seconden doorgestuurd...</p>
    </div>
    </body>
    </html>
    <?php
    exit;
}

include '../includes/betalen.inc.php';

?>