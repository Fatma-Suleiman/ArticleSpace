<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'About';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-about">

    <!-- Hero Banner -->
    <div class="position-relative rounded-3 overflow-hidden mb-5" style="height:320px;">
        <img src="/images/article-about1.jpg"
            class="w-100 h-100 object-fit-cover"
            alt="About Hero">
        <div class="position-absolute w-100 h-100 top-0 start-0"
            style="background:rgba(0,0,0,0.55);"></div>
        <div class="position-absolute top-50 start-50 translate-middle text-white text-center px-3">
            <h1 class="display-5 fw-bold">About Us</h1>
            <p class="lead mb-0">The story behind <?= Html::encode(Yii::$app->name) ?></p>
        </div>
    </div>

    <!-- Mission -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-7 text-center">
            <span class="badge bg-success text-uppercase mb-3" style="font-size:0.7rem; letter-spacing:0.1em;">Our Mission</span>
            <h2 class="fw-bold mb-3">A place for ideas that matter</h2>
            <p class="text-muted" style="font-size:1rem; line-height:1.8;">
                <?= Html::encode(Yii::$app->name) ?> is a community-driven blog platform where anyone can write,
                share, and discover articles across any topic. We believe great ideas deserve
                to be heard — no matter who you are or where you come from.
            </p>
        </div>
    </div>

    <!-- Values -->
    <div class="row text-center g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 bg-light h-100 rounded-3 p-4">
                <img src="/images/article-about2.jpg"
                    class="w-100 h-100 object-fit-cover"
                    alt="About Hero">
                <h5 class="fw-bold">Open Writing</h5>
                <p class="text-muted mb-0" style="font-size:0.9rem;">
                    Anyone can create an account and publish their thoughts. No gatekeepers, no barriers.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-light h-100 rounded-3 p-4">
                <img src="/images/article-about3.jpg"
                    class="w-100 h-100 object-fit-cover"
                    alt="About Hero">
                <h5 class="fw-bold">Diverse Perspectives</h5>
                <p class="text-muted mb-0" style="font-size:0.9rem;">
                    We celebrate different voices, backgrounds, and viewpoints. Learning starts with listening.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-light h-100 rounded-3 p-4">
                <img src="/images/article-about4.jpg"
                    class="w-100 h-100 object-fit-cover"
                    alt="About Hero">
                <h5 class="fw-bold">Continuous Growth</h5>
                <p class="text-muted mb-0" style="font-size:0.9rem;">
                    Every article is an opportunity to learn something new and push your thinking further.
                </p>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="bg-dark text-white rounded-3 p-5 text-center mb-2">
        <h3 class="fw-bold mb-2">Ready to share your story?</h3>
        <p class="text-white-50 mb-4">Join our community and start writing today.</p>
        <?php if (Yii::$app->user->isGuest): ?>
            <a href="<?= Url::to(['/site/sign-up']) ?>" class="btn btn-success px-4 me-2">Sign Up Free</a>
            <a href="<?= Url::to(['/article/index']) ?>" class="btn btn-outline-light px-4">Browse Articles</a>
        <?php else: ?>
            <a href="<?= Url::to(['/article/create']) ?>" class="btn btn-success px-4 me-2">Write an Article</a>
            <a href="<?= Url::to(['/article/index']) ?>" class="btn btn-outline-light px-4">Browse Articles</a>
        <?php endif; ?>
    </div>

</div>