<?php

/** @var yii\web\View $this */
/** @var app\models\ContactForm $model */

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Contact';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-contact">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Page Header -->
            <div class="border-start border-success border-4 ps-3 mb-4">
                <h1 class="fw-bold mb-1">Contact Us</h1>
                <p class="text-muted mb-0">Have a question or feedback? Fill in the form below and we'll get back to you.</p>
            </div>

            <div class="row g-4">

                <!-- Contact Info -->
                <div class="col-md-4">
                    <div class="card border-0 bg-light rounded-3 p-3 h-100">
                        <h6 class="fw-bold text-uppercase text-success mb-3"
                            style="font-size:0.75rem; letter-spacing:0.1em;">Get in touch</h6>

                        <div class="mb-3 pb-3 border-bottom">
                            <div class="fw-semibold text-dark" style="font-size:0.85rem;">Email</div>
                            <div class="text-muted" style="font-size:0.85rem;">
                                hello@<?= strtolower(str_replace(' ', '', Html::encode(Yii::$app->name))) ?>.com
                            </div>
                        </div>

                        <div class="mb-3 pb-3 border-bottom">
                            <div class="fw-semibold text-dark" style="font-size:0.85rem;">Response Time</div>
                            <div class="text-muted" style="font-size:0.85rem;">Within 24–48 hours</div>
                        </div>

                        <div>
                            <div class="fw-semibold text-dark" style="font-size:0.85rem;">Location</div>
                            <div class="text-muted" style="font-size:0.85rem;">Available worldwide, online</div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-3 p-4">

                        <?php $form = ActiveForm::begin([
                            'id'      => 'contact-form',
                            'options' => ['class' => ''],
                            'fieldConfig' => [
                                'options'          => ['class' => 'mb-3'],
                                'inputOptions'     => ['class' => 'form-control'],
                                'labelOptions'     => ['class' => 'form-label fw-semibold'],
                                'errorOptions'     => ['class' => 'invalid-feedback'],
                            ],
                        ]); ?>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <?= $form->field($model, 'name')->textInput([
                                    'autofocus'   => true,
                                    'placeholder' => 'Your name',
                                ])->label('Your Name') ?>
                            </div>
                            <div class="col-sm-6">
                                <?= $form->field($model, 'email')->input('email', [
                                    'placeholder' => 'your@email.com',
                                ])->label('Email Address') ?>
                            </div>
                        </div>

                        <?= $form->field($model, 'subject')->textInput([
                            'placeholder' => 'What is this about?',
                        ])->label('Subject') ?>

                        <?= $form->field($model, 'body')->textarea([
                            'rows'        => 5,
                            'placeholder' => 'Write your message here...',
                        ])->label('Message') ?>

                       

                        <div class="mt-1 d-flex align-items-center gap-3">
                            <?= Html::submitButton('Send Message', [
                                'class' => 'btn btn-success px-4',
                                'name'  => 'contact-button',
                            ]) ?>
                            <span class="text-muted" style="font-size:0.8rem;">We'll reply as soon as possible.</span>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>
