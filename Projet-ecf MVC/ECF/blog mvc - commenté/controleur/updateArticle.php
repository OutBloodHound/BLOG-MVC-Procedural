<?php
/**
 * TRAITEMENT DE LA MODIFICATION D'UN ARTICLE
 * Ce fichier permet de mettre à jour les données d'un article, son image et ses catégories.
 */

require_once '../modele/modele.php';

// 1. PRÉPARATION DES DONNÉES AVANT AFFICHAGE OU MODIFICATION
$article = getAllArticles(); // Récupère tous les articles (peu utile ici, mais présent dans ton code)
$categories = getAllCategories(); // Récupère toutes les catégories existantes pour le formulaire

// Récupération de l'ID de l'article à modifier via l'URL
$id_article = $_GET['id'];

// Récupération des données actuelles de cet article spécifique
$article = getArticleById($id_article);

// Récupération des catégories actuellement liées à cet article
$categorie_article = getCategorieByArticle($id_article);

// Création d'un tableau simple contenant uniquement les IDs des catégories liées
// (Utile pour pré-cocher les cases dans le formulaire HTML)
$id_categorie_article = array_column($categorie_article, 'id_categorie');


// 2. TRAITEMENT DU FORMULAIRE (SI SOUMIS)
if (isset($_POST) && !empty($_POST)) {
    
    // Sécurisation de la date
    $date = htmlspecialchars($_POST['date']);
    
    // GESTION DE L'IMAGE
    // Par défaut, on garde l'ancienne image stockée en base de données
    $image = $article['image'];
    
    // Si l'utilisateur a sélectionné un nouveau fichier image sans erreur
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        // On génère un nouveau nom unique
        $image = uniqid() . '.' . $ext;
        // On déplace le nouveau fichier vers le dossier 'img/'
        move_uploaded_file($_FILES['image']['tmp_name'], './asstets/img/' . $image);
    }
    
    // Sécurisation du titre et du contenu
    $titre = htmlspecialchars($_POST['titre']);
    $contenu = strip_tags($_POST['contenu']);
    $user_id = $_SESSION['user']['id'];

    // 3. MISE À JOUR DE L'ARTICLE
    // On met à jour les infos principales dans la table 'article'
    updateArticle($id_article, $date, $titre, $contenu, $image);

    // 4. MISE À JOUR DES CATÉGORIES
    // Stratégie : on supprime toutes les anciennes liaisons pour cet article...
    deleteCategoriesByArticle($id_article);

    // ...puis on recrée les nouvelles liaisons cochées dans le formulaire
    if (isset($_POST['categories'])){
        foreach ($_POST['categories'] as $id_categorie){
            addCategorie($id_article, $id_categorie);
        }
    }
    
    // Redirection vers l'accueil une fois terminé
    header('location: index.php');
    exit;
}