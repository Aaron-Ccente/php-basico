<?php
require "../vendor/autoload.php";

use App\Controllers\ArticleController;

(new ArticleController())->destroy($_GET['id']);

header("Location: index.php");
