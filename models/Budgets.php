<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "budgets".
 *
 * @property int $id
 * @property int|null $user_id
 * @property float $monthly_income
 * @property string $month
 * @property int $year
 *
 * @property Expenses[] $expenses
 * @property Users $user
 */
class Budgets extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'budgets';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id'], 'default', 'value' => null],
            [['user_id', 'year'], 'default', 'value' => null],
            [['user_id', 'year'], 'integer'],
            [['monthly_income', 'month', 'year'], 'required'],
            [['monthly_income'], 'number'],
            [['month'], 'string', 'max' => 20],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'monthly_income' => 'Monthly Income',
            'month' => 'Month',
            'year' => 'Year',
        ];
    }

    /**
     * Gets query for [[Expenses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expenses::class, ['budget_id' => 'id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

}
