<?php

require_once '../modele/modele.php';

if(isset($_POST) && !empty($_POST)){
    $pseudo = htmlspecialchars($_POST['pseudo']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    if(!empty($pseudo) && !empty($email) && !empty($password)){


        $userId = userInsert($pseudo, $email, $password);

            $_SESSION['id_user'] = $userId;
            $_SESSION['email'] = $email;
            $_SESSION['logged_in'] = true;
            
            // Redirige vers la page d'accueil ou tableau de bord
            header('Location: index.php');
            exit();
    }   
}