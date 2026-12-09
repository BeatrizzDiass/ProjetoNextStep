<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "encomendas".
 *
 * @property int $id
 * @property string $dataEncomenda
 * @property float $total
 * @property int $user_id
 * @property int $metodopagamentos_id
 * @property int|null $carrinhos_id
 *
 * @property Metodopagamentos $metodopagamentos
 * @property User $user
 * @property Linhacarrinhos[] $linhacarrinhos
 */
class Encomendas extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'encomendas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['carrinhos_id'], 'default', 'value' => null],
            [['dataEncomenda', 'total', 'user_id', 'metodopagamentos_id'], 'required'],
            [['dataEncomenda'], 'safe'],
            [['total'], 'number'],
            [['user_id', 'metodopagamentos_id', 'carrinhos_id'], 'integer'],
            [['metodopagamentos_id'], 'exist', 'skipOnError' => true, 'targetClass' => Metodopagamentos::class, 'targetAttribute' => ['metodopagamentos_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'dataEncomenda' => 'Data Encomenda',
            'total' => 'Total',
            'user_id' => 'User ID',
            'metodopagamentos_id' => 'Metodopagamentos ID',
            'carrinhos_id' => 'Carrinhos ID',
        ];
    }

    /**
     * Gets query for [[Metodopagamentos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMetodopagamentos()
    {
        return $this->hasOne(Metodopagamentos::class, ['id' => 'metodopagamentos_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getLinhacarrinhos()
    {
        return $this->hasMany(Linhacarrinhos::class, ['carrinhos_id' => 'carrinhos_id']);
    }

}
