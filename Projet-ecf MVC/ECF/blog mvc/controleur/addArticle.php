<?php
require '../modele/modele.php';

$article = getAllArticles();
$categories = getAllCategories();


if (isset($_POST) && !empty($_POST)) {
    $date = htmlspecialchars($_POST['date']);
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], 'img/' . $image);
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
    header('location: index.php');
    exit;
}

