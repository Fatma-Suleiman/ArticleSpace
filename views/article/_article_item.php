<?php
/** @var $model app\models\Article */

use yii\helpers\Html;
use yii\helpers\StringHelper;
use yii\helpers\Url;
?>

<div class="card border-0 border-bottom rounded-0 py-4">
    <div class="card-body px-0">

        <div class="d-flex justify-content-between align-items-start gap-3">

            <!-- Left: Content -->
            <div class="flex-grow-1">

                <!-- Author + Date row -->
                <div class="d-flex align-items-center gap-2 mb-2">
                    <!-- Avatar circle with first letter of username -->
                    <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                         style="width:34px; height:34px; font-size:0.8rem;">
                        <?= strtoupper(substr($model->createdBy->username, 0, 1)) ?>
                    </div>
                    <div>
                        <span class="fw-semibold text-dark" style="font-size:0.85rem;">
                            <?= Html::encode($model->createdBy->username) ?>
                        </span>
                        <span class="text-muted mx-1" style="font-size:0.75rem;">&bull;</span>
                        <span class="text-muted" style="font-size:0.8rem;">
                            <?= Yii::$app->formatter->asRelativeTime($model->created_at) ?>
                        </span>
                    </div>
                </div>

                <!-- Title -->
                <a href="<?= Url::to(['/article/view', 'slug' => $model->slug]) ?>"
                   class="text-decoration-none text-dark">
                    <h3 class="fw-bold mb-2 lh-sm" style="font-size:1.25rem; letter-spacing:-0.01em;">
                        <?= Html::encode($model->title) ?>
                    </h3>
                </a>

                <!-- Excerpt — hidden on small screens -->
                <p class="text-muted mb-3 d-none d-sm-block" style="font-size:0.92rem; line-height:1.6;">
                    <?= StringHelper::truncateWords($model->getEncodedBody(), count: 30) ?>
                </p>

                <!-- Footer row: Read link + admin actions -->
                <div class="d-flex align-items-center gap-3 flex-wrap">

                    <a href="<?= Url::to(['/article/view', 'slug' => $model->slug]) ?>"
                       class="btn btn-sm btn-outline-dark rounded-pill px-3"
                       style="font-size:0.75rem; font-weight:600; letter-spacing:0.05em; text-transform:uppercase;">
                        Read &rarr;
                    </a>



                </div>

            </div>

            <!-- Right: faint article number (decorative) -->
            <div class="fw-bold text-muted d-none d-md-block"
                 style="font-size:2.5rem; line-height:1; opacity:0.1; flex-shrink:0; user-select:none;">
                <?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>
            </div>

        </div>

    </div>
</div>
