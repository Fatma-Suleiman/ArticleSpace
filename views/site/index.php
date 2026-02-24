<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = Yii::$app->name;

// Features data
$features = [
    [
        'icon'  => 'bi-pencil-square',
        'title' => 'Write Articles',
        'desc'  => 'Share your knowledge, stories, and ideas with a growing community of readers.',
        'url'   => Url::to(['/article/create']),
    ],
    [
        'icon'  => 'bi-book',
        'title' => 'Read & Learn',
        'desc'  => 'Explore articles across different topics and gain fresh perspectives every day.',
        'url'   => Url::to(['/article/index']),
    ],
    [
        'icon'  => 'bi-people',
        'title' => 'Diverse Voices',
        'desc'  => 'Discover content written by real people from different backgrounds and fields.',
        'url'   => Url::to(['/article/index']),
    ],
    [
        'icon'  => 'bi-graph-up-arrow',
        'title' => 'Grow Daily',
        'desc'  => 'Build your knowledge and sharpen your thinking one article at a time.',
        'url'   => Url::to(['/article/index']),
    ],
];

// FAQ data
$faqs = [
    [
        'question' => 'How do I create a new article?',
        'answer' => 'After logging in, go to "Write Articles" and fill in the form to publish your content.',
    ],
    [
        'question' => 'Can I edit my articles later?',
        'answer' => 'Yes, you can edit or delete your articles anytime from your profile page.',
    ],
    [
        'question' => 'Who can read my articles?',
        'answer' => 'All articles are public. Anyone visiting the website can read them.',
    ],
    [
        'question' => 'How do I manage my account?',
        'answer' => 'You can update your profile information and see your articles under the Profile page.',
    ],
];

?>

<div class="site-index">

    <!-- Hero Image -->
    <div class="position-relative rounded-3 overflow-hidden" style="height:600px;">
        <img src="/images/article-homepage.jpg"
             class="w-100 h-100 object-fit-cover"
             alt="Homepage Hero">

        <div class="position-absolute w-100 h-100 top-0 start-0"
             style="background:rgba(0,0,0,0.5);"></div>

        <div class="position-absolute top-50 start-50 translate-middle text-white text-center px-3">
            <h1 class="display-4 fw-bold">Welcome to <?= Html::encode(Yii::$app->name) ?></h1>
            <p class="lead">A simple blog platform where ideas, stories, and knowledge come together.</p>
            <a href="<?= Url::to(['/article/index']) ?>" class="btn btn-success btn-lg">Read Articles</a>
        </div>
    </div>

    <!-- Simple Feature Row -->
    <div class="row text-center mt-5">
        <div class="col-md-4">
            <h3>Write</h3>
            <p class="text-muted">Share your ideas with the world.</p>
        </div>
        <div class="col-md-4">
            <h3>Learn</h3>
            <p class="text-muted">Read articles from different perspectives.</p>
        </div>
        <div class="col-md-4">
            <h3>Grow</h3>
            <p class="text-muted">Improve your knowledge every day.</p>
        </div>
    </div>

    <!-- Feature Cards Section -->
    <div class="py-5">

        <div class="text-center mb-5">
            <p class="text-success fw-semibold mb-1"
               style="font-size:0.8rem; letter-spacing:0.15em; text-transform:uppercase;">
                &diams; <?= Html::encode(Yii::$app->name) ?> Features &diams;
            </p>
            <h2 class="fw-bold" style="font-size:2rem;">
                Everything You Need to<br>Read &amp; Write Better
            </h2>
        </div>

        <div class="row g-4">
            <?php foreach ($features as $feature): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 text-center p-4 h-100">

                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle bg-success text-white"
                         style="width:80px; height:80px; font-size:1.8rem;
                                box-shadow: 0 0 0 8px rgba(25,135,84,0.12),
                                            0 0 0 14px rgba(25,135,84,0.06);">
                        <i class="bi <?= $feature['icon'] ?> text-white" style="font-size:1.6rem;"></i>
                    </div>

                    <h5 class="fw-bold mb-2"><?= Html::encode($feature['title']) ?></h5>

                    <p class="text-muted mb-4" style="font-size:0.9rem; line-height:1.6;">
                        <?= Html::encode($feature['desc']) ?>
                    </p>

                    <div class="mt-auto">
                        <a href="<?= $feature['url'] ?>"
                           class="btn btn-success rounded-pill px-4"
                           style="font-size:0.85rem;">
                            View Details &rarr;
                        </a>
                    </div>

                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>

    <!-- FAQ Section -->
    <div class="py-5 bg-light">
        <div class="text-center mb-5">
            <p class="text-success fw-semibold mb-1"
               style="font-size:0.8rem; letter-spacing:0.15em; text-transform:uppercase;">
               FAQs
            </p>
            <h2 class="fw-bold">Frequently Asked Questions</h2>
        </div>

        <div class="accordion" id="faqAccordion">
            <?php foreach ($faqs as $i => $faq): ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading<?= $i ?>">
                        <button class="accordion-button <?= $i != 0 ? 'collapsed' : '' ?>" 
                                type="button" data-bs-toggle="collapse" 
                                data-bs-target="#collapse<?= $i ?>" 
                                aria-expanded="<?= $i == 0 ? 'true' : 'false' ?>" 
                                aria-controls="collapse<?= $i ?>">
                            <?= Html::encode($faq['question']) ?>
                        </button>
                    </h2>
                    <div id="collapse<?= $i ?>" 
                         class="accordion-collapse collapse <?= $i == 0 ? 'show' : '' ?>" 
                         aria-labelledby="heading<?= $i ?>" 
                         data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <?= Html::encode($faq['answer']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>
