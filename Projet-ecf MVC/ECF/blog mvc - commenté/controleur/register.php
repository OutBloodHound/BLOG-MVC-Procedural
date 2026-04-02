<?php
/**
 * TRAITEMENT DE L'INSCRIPTION
 * Ce fichier gère la création d'un nouveau compte utilisateur.
 */

// Importation du modèle pour accéder à la fonction d'insertion (userInsert)
require_once '../modele/modele.php';

// On vérifie si le formulaire a été soumis (méthode POST) et s'il n'est pas vide
if(isset($_POST) && !empty($_POST)){
    
    // 1. SÉCURISATION DES DONNÉES REÇUES
    // htmlspecialchars empêche l'exécution de code malveillant (faille XSS)
    $pseudo = htmlspecialchars($_POST['pseudo']);
    $email = htmlspecialchars($_POST['email']);
    
    // 2. HACHAGE DU MOT DE PASSE
    // On ne stocke JAMAIS un mot de passe en clair. 
    // PASSWORD_BCRYPT transforme le mot de passe en une chaîne de caractères cryptée illisible.
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Vérification que tous les champs obligatoires sont bien remplis
    if(!empty($pseudo) && !empty($email) && !empty($password)){

        // 3. INSERTION DANS LA BASE DE DONNÉES
        // On appelle la fonction du modèle et on récupère l'ID de l'utilisateur créé
        $userId = userInsert($pseudo, $email, $password);

        // 4. CONNEXION AUTOMATIQUE
        // On remplit la session pour que l'utilisateur soit considéré comme "connecté" immédiatement
        $_SESSION['id_user'] = $userId;
        $_SESSION['email'] = $email;
        $_SESSION['logged_in'] = true;
        
        // 5. REDIRECTION
        // Redirige vers la page d'accueil une fois le compte créé et la session ouverte
        header('Location: index.php');
        exit(); // Interrompt le script pour valider la redirection
    }   
}