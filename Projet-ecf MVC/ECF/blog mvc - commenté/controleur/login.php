<?php 
/**
 * TRAITEMENT DE LA CONNEXION (LOGIN)
 * Ce fichier vérifie l'identité de l'utilisateur et ouvre une session s'il est reconnu.
 */

// Importation du modèle pour pouvoir interroger la table 'user'
require_once '../modele/modele.php';

// On vérifie si le formulaire a été envoyé (méthode POST) et s'il contient des données
if (isset($_POST) && !empty($_POST)){
    
    // 1. NETTOYAGE DES DONNÉES
    // 'trim' enlève les espaces inutiles, 'htmlspecialchars' empêche l'injection de scripts (faille XSS)
    $email = htmlspecialchars(trim($_POST['email']));
    
    // Le mot de passe n'est pas modifié ici car on doit vérifier sa valeur brute
    $password = $_POST['password'];
    
    // 2. RÉCUPÉRATION DE L'UTILISATEUR
    // On cherche dans la BDD s'il existe un compte avec cet email
    $user = getUserByEmail($email);
    
    // Si aucun utilisateur n'est trouvé avec cet email, on arrête le script
    if(!$user){
        exit; // Idéalement, on redirigerait vers le formulaire avec un message d'erreur
    }

    // 3. VÉRIFICATION DU MOT DE PASSE
    // On récupère l'empreinte (hash) du mot de passe stockée en BDD
    $hashedpassword = $user['password'];
    
    // 'password_verify' compare le mot de passe saisi avec le hash de la BDD de manière sécurisée
    $isAuth = password_verify($password, $hashedpassword);
    
    // 4. CRÉATION DE LA SESSION
    if($isAuth){
        // Si le mot de passe est correct, on stocke les infos essentielles dans la superglobale $_SESSION
        // Cela permettra de reconnaître l'utilisateur sur toutes les pages du site
        $_SESSION['user'] = [
            'id' => $user['id_user'], // Utile pour savoir si l'utilisateur peut modifier un article
            'pseudo' => $user['pseudo'] // Utile pour l'affichage (ex: "Bonjour [Pseudo]")
        ];
    }

    // 5. REDIRECTION
    // Une fois le traitement fini (succès ou échec), on renvoie l'utilisateur vers l'accueil
    header('Location: /index.php');
    exit; // Toujours mettre un exit après une redirection header
}

/**
 * Note : Les fonctions ob_start et les inclusions de partials sont commentées car 
 * la logique d'affichage est désormais séparée de la logique de traitement.
 */