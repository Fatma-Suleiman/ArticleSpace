<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ArticleSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Articles';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="article-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p>
            <?= Html::a('Create Article', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>


    <!-- Search & Category Filter -->
    <div class="mb-4">

        <?= Html::beginForm(['index'], 'get', ['class' => 'row g-2 align-items-center']); ?>

        <div class="col-md-4">
            <?= Html::activeTextInput($searchModel, 'title', [
                'class' => 'form-control',
                'placeholder' => 'Search by title...'
            ]) ?>
        </div>

        <div class="col-md-3">
            <?= Html::activeDropDownList($searchModel, 'category', [
                '' => 'All Categories',
                'General' => 'General',
                'Tech' => 'Tech',
                'Education' => 'Education',
                'Health' => 'Health',
                'Lifestyle' => 'Lifestyle',
            ], ['class' => 'form-select']) ?>
        </div>

        <div class="col-md-2">
            <?= Html::submitButton('Filter', ['class' => 'btn btn-success w-100']) ?>
        </div>

        <?= Html::endForm(); ?>

    </div>


    <!-- Article List -->
    <?= \yii\widgets\ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_article_item',
        'layout' => "{items}\n<div class='mt-3'>{pager}</div>",
        'emptyText' => '<div class="alert alert-warning">No articles found.</div>',
    ]); ?>

</div>
