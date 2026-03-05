<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "expenses".
 *
 * @property int $id
 * @property int|null $budget_id
 * @property string|null $category
 * @property float $amount
 * @property string $expense_date
 *
 * @property Budgets $budget
 */
class Expenses extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expenses';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['budget_id', 'category'], 'default', 'value' => null],
            [['budget_id'], 'default', 'value' => null],
            [['budget_id'], 'integer'],
            [['amount', 'expense_date'], 'required'],
            [['amount'], 'number'],
            [['expense_date'], 'safe'],
            [['category'], 'string', 'max' => 100],
            [['budget_id'], 'exist', 'skipOnError' => true, 'targetClass' => Budgets::class, 'targetAttribute' => ['budget_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'budget_id' => 'Budget ID',
            'category' => 'Category',
            'amount' => 'Amount',
            'expense_date' => 'Expense Date',
        ];
    }

    /**
     * Gets query for [[Budget]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBudget()
    {
        return $this->hasOne(Budgets::class, ['id' => 'budget_id']);
    }

}
