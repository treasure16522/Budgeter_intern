<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property int|null $school_id
 * @property string $role
 * @property string $full_name
 * @property string $email
 * @property string $password_hash
 * @property string|null $created_at
 *
 * @property Budgets[] $budgets
 * @property SavingsGoals[] $savingsGoals
 * @property Schools $school
 */
class Users extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['school_id'], 'default', 'value' => null],
            [['school_id'], 'default', 'value' => null],
            [['school_id'], 'integer'],
            [['role', 'full_name', 'email', 'password_hash'], 'required'],
            [['password_hash'], 'string'],
            [['created_at'], 'safe'],
            [['role'], 'string', 'max' => 20],
            [['full_name', 'email'], 'string', 'max' => 150],
            [['email'], 'unique'],
            [['school_id'], 'exist', 'skipOnError' => true, 'targetClass' => Schools::class, 'targetAttribute' => ['school_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'school_id' => 'School ID',
            'role' => 'Role',
            'full_name' => 'Full Name',
            'email' => 'Email',
            'password_hash' => 'Password Hash',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Budgets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBudgets()
    {
        return $this->hasMany(Budgets::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[SavingsGoals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSavingsGoals()
    {
        return $this->hasMany(SavingsGoals::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[School]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSchool()
    {
        return $this->hasOne(Schools::class, ['id' => 'school_id']);
    }

}
