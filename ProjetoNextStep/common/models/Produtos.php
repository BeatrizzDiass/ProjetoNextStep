<?php

namespace common\models;

use Yii;
use yii\helpers\Url;
use yii\web\UploadedFile;

/**
 * This is the model class for table "produtos".
 *
 * @property int $id
 * @property string $nome
 * @property string $descricao
 * @property string $imagem
 * @property float $preco
 * @property int $stock
 * @property string $cor
 * @property int $tamanho
 * @property string $material
 * @property int $marcas_id
 * @property int $categorias_id
 *
 * @property Avaliacoes[] $avaliacoes
 * @property Carrinhos[] $carrinhos
 * @property Categorias $categorias
 * @property Comentarios[] $comentarios
 * @property Favoritos[] $favoritos
 * @property Linhacarrinhos[] $linhacarrinhos
 * @property Marcas $marcas
 * @property User[] $users
 */
class Produtos extends \yii\db\ActiveRecord
{
    public $eventImage;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'produtos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nome', 'descricao', 'preco', 'stock', 'cor', 'tamanho', 'material', 'marcas_id', 'categorias_id'], 'required'],
            [['preco'], 'number'],
            [['stock', 'tamanho', 'marcas_id', 'categorias_id'], 'integer'],
            [['nome', 'cor', 'material'], 'string', 'max' => 100],
            [['descricao', 'imagem'], 'string', 'max' => 500],
            [['categorias_id'], 'exist', 'skipOnError' => true, 'targetClass' => Categorias::class, 'targetAttribute' => ['categorias_id' => 'id']],
            [['marcas_id'], 'exist', 'skipOnError' => true, 'targetClass' => Marcas::class, 'targetAttribute' => ['marcas_id' => 'id']],
            [['eventImage'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nome' => 'Nome',
            'descricao' => 'Descricao',
            'imagem' => 'Imagem',
            'preco' => 'Preco',
            'stock' => 'Stock',
            'cor' => 'Cor',
            'tamanho' => 'Tamanho',
            'material' => 'Material',
            'marcas_id' => 'Marcas ID',
            'categorias_id' => 'Categorias ID',
        ];
    }

    /**
     * Gets query for [[Avaliacoes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAvaliacoes()
    {
        return $this->hasMany(Avaliacoes::class, ['produtos_id' => 'id']);
    }

    /**
     * Gets query for [[Carrinhos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarrinhos()
    {
        return $this->hasMany(Carrinhos::class, ['produtos_id' => 'id']);
    }

    /**
     * Gets query for [[Categorias]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategorias()
    {
        return $this->hasOne(Categorias::class, ['id' => 'categorias_id']);
    }

    /**
     * Gets query for [[Comentarios]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComentarios()
    {
        return $this->hasMany(Comentarios::class, ['produtos_id' => 'id']);
    }

    /**
     * Gets query for [[Favoritos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFavoritos()
    {
        return $this->hasMany(Favoritos::class, ['produtos_id' => 'id']);
    }

    /**
     * Gets query for [[Linhacarrinhos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinhacarrinhos()
    {
        return $this->hasMany(Linhacarrinhos::class, ['produtos_id' => 'id']);
    }

    /**
     * Gets query for [[Marcas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMarcas()
    {
        return $this->hasOne(Marcas::class, ['id' => 'marcas_id']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(User::class, ['id' => 'user_id'])->viaTable('carrinhos', ['produtos_id' => 'id']);
    }


    public function upload()
    {
        if ($this->eventImage === null) {
            return true; // não foi enviado ficheiro
        }

        $fileName = $this->id . '.' . $this->eventImage->extension;

        if ($this->eventImage->saveAs($this->uploadPath() . $fileName)) {
            return $this->updateAttributes(['imagem' => $fileName]) > 0;
        }

        return false;
    }

    public function uploadPath()
    {
        return Yii::getAlias('@backend/web/imgs/');
    }

}
