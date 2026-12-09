<?php

namespace backend\modules\api\controllers;

use yii\filters\auth\QueryParamAuth;
use yii\rest\ActiveController;

class MarcaController extends ActiveController
{
    public $modelClass = 'common\models\Marcas';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'except' => ['index', 'view', 'pesquisarpornome'], // Especifique as ações que não requerem autenticação
        ];

        return $behaviors;
    }


    // Pesquisar marcas pelo nome
    //URL: api/marcas/nome/{nome}
    public function actionPesquisarpornome($nomecategoria)
    {
        $marcasmodel = $this->modelClass;
        $result = $marcasmodel::find()->where(['nome' => $nomecategoria])->all();

        return $result;
    }
}