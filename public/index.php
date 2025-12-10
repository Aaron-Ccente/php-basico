<?php
require "../vendor/autoload.php";
use App\Controllers\ArticleController;

$controller = new ArticleController();
$articles = $controller->index();
?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Artículos</title>
</head>
<body>

<h1>Lista de Artículos</h1>
<a href="create.php">Crear nuevo artículo</a>

<ul>
<?php foreach ($articles as $a): ?>
    <li>
        <b><?= $a['title'] ?></b>
        <a href="edit.php?id=<?= $a['id'] ?>">Editar</a>
        <a href="delete.php?id=<?= $a['id'] ?>">Eliminar</a>
    </li>
<?php endforeach ?>
</ul>

</body>
</html>
