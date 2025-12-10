<?php
require "../vendor/autoload.php";

use App\Controllers\ArticleController;

$controller = new ArticleController();

$article = $controller->edit($_GET['id']);

if ($_POST) {
    $controller->update($_GET['id'], $_POST);
    header("Location: index.php");
}
?>
<form method="POST">
    <input type="text" name="title" value="<?= $article['title'] ?>">
    <textarea name="content"><?= $article['content'] ?></textarea>
    <button type="submit">Actualizar</button>
</form>
