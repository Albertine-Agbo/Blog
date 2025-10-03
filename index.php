<?php
// Chargement des infos du blog (titre, propriétaire, description)
$infos = json_decode(file_get_contents('data/infos.json'), true);
// Chargement de la liste des articles
$articles = json_decode(file_get_contents('data/articles.json'), true);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($infos['titre']); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1><?php echo htmlspecialchars($infos['titre']); ?></h1>
    <!-- Lien vers la page d'administration -->
    <a href="admin.php" class="admin-link">Administration</a>
</header>
<div class="container">
    <section>
        <h2>À propos</h2>
        <!-- Affichage des infos du propriétaire -->
        <p><strong>Propriétaire :</strong> <?php echo htmlspecialchars($infos['proprietaire']); ?></p>
        <p><?php echo nl2br(htmlspecialchars($infos['description'])); ?></p>
    </section>
    <section>
        <h2>Articles récents</h2>
        <?php if (empty($articles)) : ?>
            <!-- Message si aucun article -->
            <p>Aucun article pour le moment.</p>
        <?php else : ?>
            <!-- Boucle sur les articles (du plus récent au plus ancien) -->
            <?php foreach (array_reverse($articles) as $article) : ?>
                <div class="article">
                    <h3><?php echo htmlspecialchars($article['titre']); ?></h3>
                    <!-- Affichage d'un extrait de l'article -->
                    <p><?php echo nl2br(htmlspecialchars(substr($article['contenu'], 0, 200))); ?>...</p>
                    <!-- Affichage de l'image si présente -->
                    <?php if (!empty($article['image'])) : ?>
                        <img src="<?php echo htmlspecialchars($article['image']); ?>" alt="Image de l'article" style="max-width:200px;">
                    <?php endif; ?>
                    <!-- Lien pour lire l'article complet -->
                    <a class="btn" href="article.php?id=<?php echo $article['id']; ?>">Lire la suite</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
</body>
</html> 