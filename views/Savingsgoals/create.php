<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Savings_goals $model */

$this->title = 'Create Savings Goals';
$this->params['breadcrumbs'][] = ['label' => 'Savings Goals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="savings-goals-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
