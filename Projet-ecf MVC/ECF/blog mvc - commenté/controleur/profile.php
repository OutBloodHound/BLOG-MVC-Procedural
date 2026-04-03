<?php 
$id = $_SESSION['user']['id'];
$user = getUserById($id);

if(isset($_POST) && !empty($_POST)){
    $pseudo = htmlspecialchars($_POST['pseudo']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $id_user = htmlspecialchars($_SESSION['user']['id']);
    $userUpdate = userUpdate($pseudo, $email, $password, $id_user);

    header('location: index.php');
    exit;
}


