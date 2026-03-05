<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "savings_goals".
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $goal_name
 * @property float|null $target_amount
 * @property float|null $saved_amount
 *
 * @property Users $user
 */
class Savingsgoals extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'savings_goals';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'goal_name', 'target_amount'], 'default', 'value' => null],
            [['saved_amount'], 'default', 'value' => 0],
            [['user_id'], 'default', 'value' => null],
            [['user_id'], 'integer'],
            [['target_amount', 'saved_amount'], 'number'],
            [['goal_name'], 'string', 'max' => 100],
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
            'goal_name' => 'Goal Name',
            'target_amount' => 'Target Amount',
            'saved_amount' => 'Saved Amount',
        ];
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
