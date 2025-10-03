<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $articles = json_decode(file_get_contents('data/articles.json'), true);
    $nouveaux_articles = array_filter($articles, function($a) use ($id) {
        return $a['id'] != $id;
    });
    file_put_contents('data/articles.json', json_encode(array_values($nouveaux_articles), JSON_PRETTY_PRINT));
    // Supprimer aussi les commentaires liés à cet article
    $commentaires = json_decode(file_get_contents('data/commentaires.json'), true);
    $nouveaux_commentaires = array_filter($commentaires, function($c) use ($id) {
        return $c['article_id'] != $id;
    });
    file_put_contents('data/commentaires.json', json_encode(array_values($nouveaux_commentaires), JSON_PRETTY_PRINT));
    header('Location: admin.php?msg=Article+supprimé+!');
    exit;
} else {
    header('Location: admin.php');
    exit;
} 