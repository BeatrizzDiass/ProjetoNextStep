<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "linhacarrinhos".
 *
 * @property int $id
 * @property int $quantidade
 * @property float $precounitario
 * @property float $total
 * @property int $carrinhos_id
 * @property int $produtos_id
 *
 * @property Carrinhos $carrinhos
 * @property Produtos $produtos
 */
class Linhacarrinhos extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'linhacarrinhos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['quantidade', 'precounitario', 'total', 'carrinhos_id', 'produtos_id'], 'required'],
            [['quantidade', 'carrinhos_id', 'produtos_id'], 'integer'],
            [['precounitario', 'total'], 'number'],
            [['carrinhos_id'], 'exist', 'skipOnError' => true, 'targetClass' => Carrinhos::class, 'targetAttribute' => ['carrinhos_id' => 'id']],
            [['produtos_id'], 'exist', 'skipOnError' => true, 'targetClass' => Produtos::class, 'targetAttribute' => ['produtos_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'quantidade' => 'Quantidade',
            'precounitario' => 'Precounitario',
            'total' => 'Total',
            'carrinhos_id' => 'Carrinhos ID',
            'produtos_id' => 'Produtos ID',
        ];
    }

    /**
     * Gets query for [[Carrinhos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarrinhos()
    {
        return $this->hasOne(Carrinhos::class, ['id' => 'carrinhos_id']);
    }

    /**
     * Gets query for [[Produtos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProdutos()
    {
        return $this->hasOne(Produtos::class, ['id' => 'produtos_id']);
    }

}
