<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $image = trim($_POST['image']);
    $articles = json_decode(file_get_contents('data/articles.json'), true);
    $id = time(); // ID unique basé sur le timestamp
    $articles[] = [
        'id' => $id,
        'titre' => $titre,
        'contenu' => $contenu,
        'image' => $image
    ];
    file_put_contents('data/articles.json', json_encode($articles, JSON_PRETTY_PRINT));
    header('Location: admin.php?msg=Article+ajouté+!');
    exit;
} else {
    header('Location: admin.php');
    exit;
} 