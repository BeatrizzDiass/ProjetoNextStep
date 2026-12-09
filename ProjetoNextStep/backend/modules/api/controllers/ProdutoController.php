<?php

namespace backend\modules\api\controllers;

use yii\filters\auth\QueryParamAuth;
use yii\rest\ActiveController;

class ProdutoController extends ActiveController
{


    public $modelClass = 'common\models\Produtos';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'except' => ['index', 'view', 'getprodutosfiltrados'], // Estas ações são públicas
            //'only' => ['index'],
        ];

        return $behaviors;
    }



    // Produtos filtrados por categoria e marca
    public function actionGetprodutosfiltrados()
    {
        $model = new $this->modelClass;

        return $model::find()
            ->where(['categorias_id' => \Yii::$app->request->get('categorias_id')])
            ->andWhere(['marcas_id' => \Yii::$app->request->get('marcas_id')])
            ->all();
    }
}