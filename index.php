<?php
require_once __DIR__ . '/Controller/UserController.php';

$controller = new UserController();
$controller->handle();

$model          = $controller->getModel();
$view           = $controller->getView();
$errors         = $controller->getErrors();
$strategies     = $controller->getStrategies();
$currentKey     = $controller->getCurrentStrategyKey();
$oldInput       = $controller->getOldInput();
$users          = $model->getUsers();
$stats          = $model->getAgeStats();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs — PHP MVC</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">

</head>
<body>

<header class="app-header">
    <h1 class="app-title">Gestion des Utilisateurs</h1>

</header>

<?php $view->renderNotifications(); ?>
<?php $view->renderErrors($errors); ?>

<div class="layout">

    <div>
        <?php $view->renderAddForm($oldInput); ?>
    </div>

    <div>
        <?php $view->renderSortForm($strategies, $currentKey); ?>
    </div>

    <div class="col-full">
        <?php $view->renderUserList($users, $stats); ?>
    </div>

    <div class="col-full">
        <?php $view->renderPatternDiagram(); ?>
    </div>

</div>

<footer class="app-footer">
    
</footer>

</body>
</html>