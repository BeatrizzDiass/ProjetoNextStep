<?php
namespace backend\modules\api\controllers;
use yii\filters\auth\QueryParamAuth;

class MetodopagamentoController extends \yii\rest\ActiveController
{
    public $modelClass = 'common\models\MetodoPagamentos';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'only' => ['pesquisarpornome', 'index', 'view'], // Especifique as ações que requerem autenticação

        ];

        return $behaviors;
    }

    //pesquisar metodos de pagamento pelo nome
    //URL: api/metodopagamentos/nome/{nome}
    public function actionPesquisarpornome($metodopagamento)
    {
        $metodomodel = $this->modelClass;
        $metodopagamento = $metodomodel::find()
            ->where(['nome' => $metodopagamento])
            ->all();
        return $metodopagamento;
    }
}