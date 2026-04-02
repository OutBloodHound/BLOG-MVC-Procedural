<?php

require_once '../modele/modele.php';


$article = getAllArticles();
$categories = getAllCategories();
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