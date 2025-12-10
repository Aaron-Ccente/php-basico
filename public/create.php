<?php
require "../vendor/autoload.php";

use App\Controllers\ArticleController;

if ($_POST) {
    (new ArticleController())->store($_POST);
    header("Location: index.php");
}
?>
<form method="POST">
    <input type="text" name="title" placeholder="Título" required>
    <textarea name="content" placeholder="Contenido" required></textarea>
    <button type="submit">Guardar</button>
</form>
