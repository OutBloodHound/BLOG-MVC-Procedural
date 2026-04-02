<?php 
// ob_start();
// require_once 'function.php';
// require_once 'partials/header.php';

require_once '../modele/modele.php';


if (isset($_POST)&& !empty($_POST)){
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];
    $user =  getUserByEmail($email);
    if(!$user){
        exit;
    }
    $hashedpassword = $user['password'];
    $isAuth = password_verify($password, $hashedpassword);
    if($isAuth){
        $_SESSION['user'] = [
            'id' => $user['id_user'],
            'pseudo' => $user['pseudo']
        ];
    }

    header('Location: /index.php');
    exit;
}

// require_once 'partials/footer.php';
// ob_end_flush();
