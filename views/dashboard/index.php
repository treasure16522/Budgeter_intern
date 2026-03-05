<?php
use yii\helpers\Url;
?>

<h1>School Budgeting Dashboard</h1>

<div style="display:flex; gap:20px; flex-wrap:wrap;">
    <a class="btn btn-primary" href="<?= Url::to(['/schools/index']) ?>">Schools</a>
    <a class="btn btn-success" href="<?= Url::to(['/user/index']) ?>">Users</a>
    <a class="btn btn-info" href="<?= Url::to(['/budget/index']) ?>">Budgets</a>
    <a class="btn btn-warning" href="<?= Url::to(['/expense/index']) ?>">Expenses</a>
    <a class="btn btn-danger" href="<?= Url::to(['/savings-goals/index']) ?>">Savings Goals</a>
</div>

