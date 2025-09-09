<?php
session_start();

include '../connection/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $wachtwoord = $_POST['wachtwoord'];

    // Valideer input
    if (empty($email) || empty($wachtwoord)) {
        $_SESSION['error'] = 'Vul alle velden in';
        header('Location: ../index.php?page=login');
        exit();
    }

    try{
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

//        var_dump($user);
//        exit();

        if ($user) {

            // Controleer wachtwoord (LET OP: nog geen hashing!)
            if ($wachtwoord == $user['wachtwoord']) {
                // Inloggen succesvol
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];

                $_SESSION['user_role'] = $user['roleid'];
                $_SESSION['role'] = $user['roleid'];

                // Doorverwijzen op basis van rol
                switch ($user['roleid']) {
                    case 5:
                        header('Location: ../index.php?page=klant_overzicht');
                        break;
                    case 6:
                        header('Location: ../index.php?page=medewerker_overzicht');
                        break;
                    case 7:
                        header('Location: ../index.php?page=manager_overzicht');
                        break;
                    case 8:
                        header('Location: ../index.php?page=admin_overzicht');
                        break;
                    default:
                        $_SESSION['error'] = 'Onbekende gebruikersrol';
                        header('Location: ../index.php?page=login');
                        break;
                }
                exit();
            }

        }
        // Als gebruiker niet gevonden is of wachtwoord niet klopt
        $_SESSION['error'] = 'Ongeldig e-mailadres of wachtwoord';
        header('Location: ../index.php?page=login');
        exit();


    } catch (PDOException $e) {
        $_SESSION['error'] = 'Er is een technische fout opgetreden: ' . $e->getMessage();
        header('Location: ../index.php?page=login');
        exit();
    }
} else {
//     Directe toegang tot inloggen.php voorkomen
    header('Location: ../index.php?page=login');
    exit();
}
