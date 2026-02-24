<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Article[] $articles */

$this->title = 'Author Dashboard';
$this->params['breadcrumbs'][] = $this->title;
?>

<h1><?= Html::encode($this->title) ?></h1>

<h3>Welcome, <?= Html::encode(Yii::$app->user->identity->username) ?>!</h3>

<!-- Logout button -->
<div class="mb-4">
    <?= Html::beginForm(['/site/logout'], 'post') ?>
    <?= Html::submitButton('Logout', ['class' => 'btn btn-danger']) ?>
    <?= Html::endForm() ?>
</div>

<h4 class="mt-4">My Articles</h4>

<?php if (!empty($articles)): ?>
    <ul class="list-group">
        <?php foreach ($articles as $article): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= Html::a(Html::encode($article->title), ['article/view', 'slug' => $article->slug]) ?>
                <span>
                    <?= Html::a('Edit', ['article/update', 'slug' => $article->slug], ['class' => 'btn btn-sm btn-primary me-1']) ?>
                    <?= Html::a('Delete', ['article/delete', 'slug' => $article->slug], [
                        'class' => 'btn btn-sm btn-danger',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this article?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>You have not created any articles yet.</p>
<?php endif; ?>
