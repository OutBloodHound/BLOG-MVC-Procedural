<?php

/**
 * CONTRÔLEUR PRINCIPAL
 * Contient les fonctions appelées par le routeur (index.php)
 */

require_once 'modele/modele.php';

/**
 * Affiche la page d'accueil avec tous les articles
 */
function accueil()
{
    // Récupère les données via le modèle
    $articles = getAllArticles();
    // Charge la vue correspondante
    require 'vue/vueIndex.php';
}

/**
 * Affiche le détail d'un article et ses commentaires
 */
function article($idArticle)
{
    $article = getArticleById($idArticle);
    $commentaires = getCommentaireByArticle($idArticle);
    $id_article = $idArticle;
    require './vue/vueArticle.php';
}

/**
 * Affiche les articles appartenant à une catégorie spécifique
 */
function categorie($idCategorie)
{
    $categorie = getCategoriesById($idCategorie);
    $articles = getArticleByCategorie($idCategorie);
    require './vue/vueCategorie.php';
}

/**
 * Affiche simplement la page de connexion
 */
function connexion()
{
    require './vue/vueLogin.php';
}

/**
 * Traite la tentative de connexion (POST)
 */
function login()
{
    if (isset($_POST) && !empty($_POST)) {
        // Nettoyage des entrées
        $email = htmlspecialchars(trim($_POST['email']));
        $password = $_POST['password'];

        // Récupération de l'utilisateur en BDD
        $user = getUserByEmail($email);
        if (!$user) {
            exit; // Idéalement, rediriger avec un message d'erreur ici
        }

        // Vérification sécurisée du mot de passe haché
        $hashedpassword = $user['password'];
        $isAuth = password_verify($password, $hashedpassword);

        if ($isAuth) {
            // Stockage des infos en session si authentifié
            $_SESSION['user'] = [
                'id' => $user['id_user'],
                'pseudo' => $user['pseudo']
            ];
        }

        header('Location: /index.php');
        exit;
    }
}

/**
 * Affiche la page d'inscription
 */
function inscription()
{
    require './vue/vueRegister.php';
}

/**
 * Traite la création d'un nouveau compte utilisateur
 */
function register()
{
    if (isset($_POST) && !empty($_POST)) {
        $pseudo = htmlspecialchars($_POST['pseudo']);
        $email = htmlspecialchars($_POST['email']);
        // Hachage du mot de passe avant insertion
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        if (!empty($pseudo) && !empty($email) && !empty($password)) {
            // Insertion en BDD et récupération de l'ID généré
            $userId = userInsert($pseudo, $email, $password);

            // Connecte l'utilisateur immédiatement
            $_SESSION['id_user'] = $userId;
            $_SESSION['email'] = $email;
            $_SESSION['logged_in'] = true;

            header('Location: index.php');
            exit();
        }
        // Debug en cas d'erreur de saisie
        var_dump($_POST);
    }
}

/**
 * Affiche le formulaire de création d'un article
 */
function goToAddArticle()
{
    $categories = getAllCategories();
    require './vue/vueAddarticle.php';
}

/**
 * Traite l'ajout d'un nouvel article (données + image + catégories)
 */
function ajoutArticle()
{
    if (isset($_POST) && !empty($_POST)) {
        $date = htmlspecialchars($_POST['date']);
        $image = '';

        // Gestion de l'upload d'image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            // Génère un nom unique pour éviter d'écraser une image existante
            $image = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], './assets/img/' . $image);
        }

        $titre = htmlspecialchars($_POST['titre']);
        $contenu = strip_tags($_POST['contenu']); // Supprime les balises HTML pour la sécurité
        $user_id = $_SESSION['user']['id'];

        // Insertion de l'article
        $new_article = addArticle($date, $titre, $contenu, $image, $user_id);

        // Liaison des catégories cochées
        if (isset($_POST['categories'])) {
            foreach ($_POST['categories'] as $id_categorie) {
                addCategorie($new_article, $id_categorie);
            }
        }
    }
    header('location: index.php');
    exit;
}

/**
 * Affiche le formulaire de modification avec les données actuelles
 */
function goToUpdateArticle($id_article)
{
    $article = getArticleById($id_article);
    $categories = getAllCategories();
    $categorie_article = getCategorieByArticle($id_article);
    // Extrait uniquement les IDs des catégories pour cocher les cases dans la vue
    $id_categorie_article = array_column($categorie_article, 'id_categorie');
    require './vue/vueUpdateArticle.php';
}

/**
 * Traite la mise à jour d'un article existant
 */
function modifierArticle($id_article)
{
    // Récupération de l'existant
    $id_article = $_GET['id'];
    $article = getArticleById($id_article);

    if (isset($_POST) && !empty($_POST)) {
        $date = htmlspecialchars($_POST['date']);
        $image = $article['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], './assets/img/' . $image);
        }
        $titre = htmlspecialchars($_POST['titre']);
        $contenu = strip_tags($_POST['contenu']);
        $user_id = $_SESSION['user']['id'];

        updateArticle($id_article, $date, $titre, $contenu, $image);

        deleteCategoriesByArticle($id_article);

        if (isset($_POST['categories'])) {
            foreach ($_POST['categories'] as $id_categorie) {
                addCategorie($id_article, $id_categorie);
            }
        }
        header('location: index.php');
        exit;
    }
}

function supprArticle()
{
    $id = $_GET['id'];
    $article = getArticleById($id);

    articleDelete($id);

    header('Location: index.php');
    exit;
}

function modifyProfile($id_user)
{
    // var_dump($_POST);
    // die();
    if (isset($_POST) && !empty($_POST)) {
        $pseudo = htmlspecialchars($_POST['pseudo']);
        $email = htmlspecialchars($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $id_user = htmlspecialchars($_SESSION['user']['id']);
        $userUpdate = userUpdate($pseudo, $email, $password, $id_user);

        header('location: index.php');
        exit;
    }
}

function goToProfile(){
    $id = $_SESSION['user']['id'];
    $user = getUserById($id);
    $id_user = $id;
    require './vue/vueProfile.php';
}

function ajoutCommentaire(){
    
    $id_article = $_GET['id'];  

    if(isset($_POST) && !empty($_POST)){
    $contenu = htmlspecialchars($_POST['contenu']);
    $user_id = $_SESSION['user']['id'];
    addCommentaire($contenu, $user_id, $id_article);
    header("location: index.php?action=article&id=" . $id_article);
    exit;
}
}