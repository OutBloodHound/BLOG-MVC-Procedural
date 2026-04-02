<?php
/**
 * TRAITEMENT DE L'AJOUT D'UN ARTICLE
 * Ce fichier gère la réception des données du formulaire, l'upload de l'image
 * et l'enregistrement en base de données.
 */

require '../modele/modele.php';

// Récupération initiale (potentiellement pour affichage ou vérification)
$article = getAllArticles();
$categories = getAllCategories();

// Vérifie si le formulaire a été soumis via la méthode POST et n'est pas vide
if (isset($_POST) && !empty($_POST)) {
    
    // Sécurisation de la date reçue
    $date = htmlspecialchars($_POST['date']);
    
    // Initialisation du nom de l'image
    $image = '';
    
    // GESTION DE L'UPLOAD DE L'IMAGE
    // On vérifie si un fichier a été envoyé et s'il n'y a pas d'erreur d'upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        // Récupération de l'extension du fichier (ex: jpg, png)
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        
        // Génération d'un nom unique pour l'image afin d'éviter les doublons sur le serveur
        $image = uniqid() . '.' . $ext;
        
        // Déplacement du fichier temporaire vers le dossier final 'img/'
        move_uploaded_file($_FILES['image']['tmp_name'], 'img/' . $image);
    }
    
    // Sécurisation du titre contre les failles XSS
    $titre = htmlspecialchars($_POST['titre']);
    
    // Nettoyage du contenu en supprimant les balises HTML éventuelles
    $contenu = strip_tags($_POST['contenu']);
    
    // Récupération de l'ID de l'utilisateur connecté via la session
    $user_id = $_SESSION['user']['id'];

    // INSERTION DANS LA BDD
    // On insère l'article et on récupère l'ID de cet article fraîchement créé
    $new_article = addArticle($date, $titre, $contenu, $image, $user_id);

    // GESTION DES CATÉGORIES
    // Si des catégories ont été cochées dans le formulaire (tableau 'categories')
    if (isset($_POST['categories'])){
        // On boucle sur chaque ID de catégorie sélectionnée
        foreach ($_POST['categories'] as $id_categorie){
            // On lie l'article à la catégorie dans la table de liaison (relation Many-to-Many)
            addCategorie($new_article, $id_categorie);
        }
    }
    
    // Redirection vers la page d'accueil après le succès de l'opération
    header('location: index.php');
    exit; // Arrêt du script pour s'assurer que la redirection soit effective
}