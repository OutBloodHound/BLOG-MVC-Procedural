<?php
$id = $_GET['id'];
$article = getArticleById($id);

articleDelete($id);

header('Location: index.php');
exit;
