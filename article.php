<?php
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = $_GET['id'];
$articles = json_decode(file_get_contents('data/articles.json'), true);
$article = null;
foreach ($articles as $a) {
    if ($a['id'] == $id) {
        $article = $a;
        break;
    }
}
if (!$article) {
    echo "<p>Article introuvable.</p>";
    exit;
}
$commentaires = json_decode(file_get_contents('data/commentaires.json'), true);
$commentaires_article = array_filter($commentaires, function($c) use ($id) {
    return $c['article_id'] == $id;
});
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($article['titre']); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1><?php echo htmlspecialchars($article['titre']); ?></h1>
    <a href="index.php" class="admin-link">Retour au blog</a>
</header>
<div class="container">
    <div class="article">
        <?php if (!empty($article['image'])) : ?>
            <img src="<?php echo htmlspecialchars($article['image']); ?>" alt="Image de l'article" style="max-width:300px;">
        <?php endif; ?>
        <p><?php echo nl2br(htmlspecialchars($article['contenu'])); ?></p>
    </div>
    <section>
        <h2>Commentaires</h2>
        <?php if (empty($commentaires_article)) : ?>
            <p>Aucun commentaire pour cet article.</p>
        <?php else : ?>
            <?php foreach ($commentaires_article as $commentaire) : ?>
                <div class="comment">
                    <strong><?php echo htmlspecialchars($commentaire['auteur']); ?></strong> :<br>
                    <?php echo nl2br(htmlspecialchars($commentaire['texte'])); ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
    <section>
        <h2>Ajouter un commentaire</h2>
        <form method="post" action="ajouter_commentaire.php">
            <input type="hidden" name="article_id" value="<?php echo $article['id']; ?>">
            <label>Votre nom :</label>
            <input type="text" name="auteur" required>
            <label>Commentaire :</label>
            <textarea name="texte" required></textarea>
            <input type="submit" class="btn" value="Envoyer">
        </form>
    </section>
</div>
</body>
</html> 