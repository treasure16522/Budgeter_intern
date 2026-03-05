<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Savings_goals $model */

$this->title = 'Update Savings Goals: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Savings Goals', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="savings-goals-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
