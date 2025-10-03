<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article_id = $_POST['article_id'];
    $auteur = trim($_POST['auteur']);
    $texte = trim($_POST['texte']);
    $commentaires = json_decode(file_get_contents('data/commentaires.json'), true);
    $commentaires[] = [
        'article_id' => $article_id,
        'auteur' => $auteur,
        'texte' => $texte,
        'date' => date('Y-m-d H:i:s')
    ];
    file_put_contents('data/commentaires.json', json_encode($commentaires, JSON_PRETTY_PRINT));
    header('Location: article.php?id=' . $article_id);
    exit;
} else {
    header('Location: index.php');
    exit;
} 