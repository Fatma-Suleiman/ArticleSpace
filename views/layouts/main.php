<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag([
    'rel' => 'icon',
    'type' => 'image/x-icon',
    'href' => Yii::getAlias('@web/favicon.ico')
]);

// Bootstrap Icons CDN
$this->registerLinkTag([
    'rel' => 'stylesheet',
    'href' => 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css'
]);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">

<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <style>
        #footer a:hover {
            color: #198754 !important;
        }
    </style>
</head>

<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
<?php
NavBar::begin([
    'brandLabel' => Yii::$app->name,
    'brandUrl' => ['/site/index'],
    'options' => ['class' => 'navbar-expand-md navbar-dark bg-success fixed-top']
]);

$menuItems = [
    ['label' => 'About', 'url' => ['/site/about']],
    ['label' => 'Contact', 'url' => ['/site/contact']],
    ['label' => 'Articles', 'url' => ['/article/index']],
];

if (Yii::$app->user->isGuest) {

    // Guest menu
    $menuItems[] = ['label' => 'Login', 'url' => ['/site/login']];
    $menuItems[] = ['label' => 'Signup', 'url' => ['/site/sign-up']];

} else {

    // Logged-in user avatar
    $username = Yii::$app->user->identity->username;
    $avatarLetter = strtoupper(mb_substr($username, 0, 1));

    $avatarHtml = '
        <div class="rounded-circle bg-light text-success d-flex align-items-center justify-content-center"
             style="width:36px;height:36px;font-weight:bold;font-size:14px;">
            ' . Html::encode($avatarLetter) . '
        </div>
    ';

    $menuItems[] = [
        'label' => $avatarHtml,
        'url' => ['/site/profile'],
        'encode' => false,
        'linkOptions' => [
            'title' => 'My Profile',
            'class' => 'd-flex align-items-center'
        ]
    ];

    
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ms-auto gap-4'],
    'items' => $menuItems,
    'encodeLabels' => false,
]);

NavBar::end();
?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto bg-dark text-white pt-5">
    <div class="container">

        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="fw-bold"><?= Html::encode(Yii::$app->name) ?></h5>
                <p class="text-white-50" style="font-size:0.9rem;">
                    A simple blog platform where ideas, stories, and knowledge come together.
                </p>
            </div>

            <div class="col-md-4 mb-4 mb-md-0">
                <h6 class="fw-bold">Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="<?= Url::to(['/site/index']) ?>" class="text-white-50 text-decoration-none">Home</a></li>
                    <li><a href="<?= Url::to(['/site/about']) ?>" class="text-white-50 text-decoration-none">About</a></li>
                    <li><a href="<?= Url::to(['/site/contact']) ?>" class="text-white-50 text-decoration-none">Contact</a></li>
                    <li><a href="<?= Url::to(['/article/index']) ?>" class="text-white-50 text-decoration-none">Articles</a></li>
                </ul>
            </div>

            <div class="col-md-4 text-center text-md-start">
                <h6 class="fw-bold">Connect</h6>
                <a href="#" class="text-white me-2"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-white me-2"><i class="bi bi-twitter"></i></a>
                <a href="#" class="text-white me-2"><i class="bi bi-instagram"></i></a>
                <a href="#" class="text-white"><i class="bi bi-linkedin"></i></a>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col text-center text-white-50" style="font-size:0.8rem;">
                &copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?>. All rights reserved.
            </div>
        </div>

    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
