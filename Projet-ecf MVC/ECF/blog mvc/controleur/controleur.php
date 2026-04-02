<?php

require_once 'modele/modele.php';

// Affiche la page d'accuiel du blog
function accueil()
{
    $articles = getAllArticles();
    require 'vue/vueIndex.php';
}

function article($idArticle)
{
    $article = getArticleById($idArticle);
    $commentaires = getCommentaireByArticle($idArticle);
    require './vue/vueArticle.php';
}

function categorie($idCategorie)
{
    $categorie = getCategoriesById($idCategorie);
    $articles = getArticleByCategorie($idCategorie);
    require './vue/vueCategorie.php';
}

function connexion(){
    require './vue/vueLogin.php';
}

function login()
{
    if (isset($_POST) && !empty($_POST)) {
        $email = htmlspecialchars(trim($_POST['email']));
        $password = $_POST['password'];
        $user =  getUserByEmail($email);
        if (!$user) {
            exit;
        }
        $hashedpassword = $user['password'];
        $isAuth = password_verify($password, $hashedpassword);
        if ($isAuth) {
            $_SESSION['user'] = [
                'id' => $user['id_user'],
                'pseudo' => $user['pseudo']
            ];
        }

        header('Location: /index.php');
        exit;
    }
}

function inscription(){
    require './vue/vueRegister.php';
}


function register(){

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

    var_dump($_POST);

}
}

function goToAddArticle(){
    
    $categories = getAllCategories();
    require './vue/vueAddarticle.php';
}

function ajoutArticle(){
    if (isset($_POST) && !empty($_POST)) {
        $date = htmlspecialchars($_POST['date']);
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], './assets/img/' . $image);
        }
        $titre = htmlspecialchars($_POST['titre']);
        $contenu = strip_tags($_POST['contenu']);
        $user_id = $_SESSION['user']['id'];

        $new_article = addArticle($date, $titre, $contenu, $image, $user_id);

        if (isset($_POST['categories'])){
            foreach ($_POST['categories'] as $id_categorie){
            addCategorie($new_article, $id_categorie);
            }
        }
        
    }
    header('location: index.php');
    exit;

}

function goToUpdateArticle($id_article){
    $article = getArticleById($id_article);
    $categories = getAllCategories();
    $categorie_article = getCategorieByArticle($id_article);
$id_categorie_article = array_column($categorie_article, 'id_categorie');
    require './vue/vueUpdateArticle.php';
}

function modifierArticle($id_article){
    $article = getAllArticles();

$id_article = $_GET['id'];
$article = getArticleById($id_article);
$categorie_article = getCategorieByArticle($id_article);
$id_categorie_article = array_column($categorie_article, 'id_categorie');

if (isset($_POST) && !empty($_POST)) {
    $date = htmlspecialchars($_POST['date']);
    $image = $article['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], 'img/' . $image);
    }
    $titre = htmlspecialchars($_POST['titre']);
    $contenu = strip_tags($_POST['contenu']);
    $user_id = $_SESSION['user']['id'];

    updateArticle($id_article, $date, $titre, $contenu, $image);

    deleteCategoriesByArticle($id_article);

    if (isset($_POST['categories'])){
        foreach ($_POST['categories'] as $id_categorie){
            addCategorie($id_article, $id_categorie);
        }
    }
    header('location: index.php');
    exit;
}
}