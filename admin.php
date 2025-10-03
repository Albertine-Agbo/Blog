<?php
// Chargement des infos du blog et des articles
$infos = json_decode(file_get_contents('data/infos.json'), true);
$articles = json_decode(file_get_contents('data/articles.json'), true);
// Message de confirmation (après action)
$message = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - <?php echo htmlspecialchars($infos['titre']); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>Administration</h1>
    <!-- Lien retour vers la page d'accueil -->
    <a href="index.php" class="admin-link">Retour au blog</a>
</header>
<div class="container">
    <?php if ($message) : ?>
        <!-- Affichage d'un message de confirmation -->
        <p style="color:green;"><strong><?php echo htmlspecialchars($message); ?></strong></p>
    <?php endif; ?>
    <section>
        <h2>Modifier les infos du blog</h2>
        <!-- Formulaire pour modifier le titre, le propriétaire et la description du blog -->
        <form method="post" action="admin.php">
            <input type="hidden" name="action" value="modifier_infos">
            <label>Titre du blog :</label>
            <input type="text" name="titre" value="<?php echo htmlspecialchars($infos['titre']); ?>" required>
            <label>Propriétaire :</label>
            <input type="text" name="proprietaire" value="<?php echo htmlspecialchars($infos['proprietaire']); ?>" required>
            <label>Description :</label>
            <textarea name="description" required><?php echo htmlspecialchars($infos['description']); ?></textarea>
            <input type="submit" class="btn" value="Enregistrer">
        </form>
    </section>
    <section>
        <h2>Ajouter un article</h2>
        <!-- Formulaire pour ajouter un nouvel article -->
        <form method="post" action="ajouter_article.php" enctype="multipart/form-data">
            <label>Titre :</label>
            <input type="text" name="titre" required>
            <label>Contenu :</label>
            <textarea name="contenu" required></textarea>
            <label>Image (optionnelle, URL ou chemin relatif) :</label>
            <input type="text" name="image">
            <input type="submit" class="btn" value="Ajouter">
        </form>
    </section>
    <section>
        <h2>Supprimer un article</h2>
        <!-- Formulaire pour supprimer un article existant -->
        <form method="post" action="supprimer_article.php">
            <label>Choisir l'article à supprimer :</label>
            <select name="id" required>
                <?php foreach ($articles as $article) : ?>
                    <option value="<?php echo $article['id']; ?>"><?php echo htmlspecialchars($article['titre']); ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" class="btn" value="Supprimer">
        </form>
    </section>
</div>
<?php
// Traitement de la modification des infos du blog
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'modifier_infos') {
    // Mise à jour des infos avec les valeurs du formulaire
    $infos['titre'] = $_POST['titre'];
    $infos['proprietaire'] = $_POST['proprietaire'];
    $infos['description'] = $_POST['description'];
    // Sauvegarde dans le fichier JSON
    file_put_contents('data/infos.json', json_encode($infos, JSON_PRETTY_PRINT));
    // Redirection avec message de succès
    header('Location: admin.php?msg=Infos+modifiées+!');
    exit;
}
?>
</body>
</html> 