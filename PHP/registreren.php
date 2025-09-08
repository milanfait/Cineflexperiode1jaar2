<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("../connection/connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Check if email already exists
    $sql = "SELECT * FROM users WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = 'Email already exists.';
        $_SESSION['formData'] = $_POST;
//        header('Location: ../index.php?page=registreren');
//        exit();
    }

    // Password confirmation check
//    if ($_POST['wachtwoord'] !== $_POST['confirmPassword']) {
//        $_SESSION['error'] = 'Passwords do not match.';
//        $_SESSION['formData'] = $_POST;
//        header('Location: ../index.php?page=registreren');
//        exit();
//    }

//    $_SESSION['formData'] = $_POST;

    // Collect form data
    $email = $_POST['email'];
    $wachtwoord = $_POST['wachtwoord'];
    $hashedPassword = wachtwoord_hash($wachtwoord, PASSWORD_DEFAULT);
    $voornaam = $_POST['voornaam'];
    $tussenvoegsel = $_POST['tussenvoegsel'];
    $achternaam = $_POST['achternaam'];
    $geboortedatum = $_POST['geboortedatum'];
    $geslacht = $_POST['geslacht'];
    $telefoonnummer = $_POST['telefoonnummer'];
    $roles = isset($_POST['roles']) ? $_POST['roles'] : [];

    // Ensure gebruikersnaam is not empty
    if (!empty($_POST['gebruikersnaam'])) {
        $gebruikersnaam = $_POST['gebruikersnaam'];
    } else {
        $randomNum = rand(100, 999);
        $gebruikersnaam = strtolower($voornaam . $achternaam . $randomNum);
    }

    // Default role if none selected
    if (empty($roles)) {
        $roles = ['klant'];
    }

    try {
        // Insert user
        $sql = "INSERT INTO `users` (`email`, `wachtwoord`, `gebruikersnaam`, `voornaam`, `tussenvoegsel`, `achternaam`, `geboortedatum`, `geslacht`, `telefoonnummer`,'roleid')
        VALUES (:email, :wachtwoord, :gebruikersnaam, :voornaam, :tussenoegsel, :achternaam, :geboortedatum, :geslacht, :telefoonnummer,'1')";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':wachtwoord', $hashedPassword);
        $stmt->bindParam(':gebruikersnaam', $gebruikersnaam);
        $stmt->bindParam(':voornaam', $voornaam);
        $stmt->bindParam(':tussenvoegsel', $tussenvoegsel);
        $stmt->bindParam(':achternaam', $achternaam);
        $stmt->bindParam(':geboortedatum', $geboortedatum);
        $stmt->bindParam(':geslacht', $geslacht);
        $stmt->bindParam(':telefoonnummer', $telefoonnummer);

        try {
            $stmt->execute();
        } catch (PDOException $e) {
            echo "User insert failed: " . $e->getMessage();
            echo "<pre>Form data:\n";
//            print_r([
//                'email' => $email,
//                'wachtwoord' => $hashedPassword,
//                'gebruikersnaam' => $gebruikersnaam,
//                'voornaam' => $voornaam,
//                'tussenvoegsel' => $tussenvoegsel,
//                'achternaam' => $achternaam,
//                'geboortedatum' => $geboortedatum,
//                'geslacht' => $geslacht,
//                'telefoonnummer' => $telefoonnummer
//            ]);
//            echo "</pre>";
//            exit;
        }

//        $userId = $pdo->lastInsertId();
//        $_SESSION['user_id'] = $userId;
//

//        $sql = "INSERT INTO `userroles` (`FKuserID`, `FKroleID`) VALUES (:user_id, :role_id)";
//        $stmt = $pdo->prepare($sql);
//
//        foreach ($roles as $role) {
//            if (isset($roleIds[$role])) {
//                $stmt->bindValue(':user_id', $userId);
//                $stmt->bindValue(':role_id', $roleIds[$role]);
//                $stmt->execute();
//            }
//        }

        // Clear form data after success
//        unset($_SESSION['formData']);

    } catch (PDOException $e) {
        die('Registration failed: ' . $e->getMessage());
    }

} else {
    echo "This page can only be accessed via the registration form.";
}
?>
