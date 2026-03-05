<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Savings_goals $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="savings-goals-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'goal_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'target_amount')->textInput() ?>

    <?= $form->field($model, 'saved_amount')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
