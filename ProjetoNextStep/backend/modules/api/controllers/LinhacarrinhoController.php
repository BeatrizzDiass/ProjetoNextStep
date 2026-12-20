<?php
namespace backend\modules\api\controllers;

use common\models\Produtos;
use yii\filters\auth\QueryParamAuth;

class LinhacarrinhoController extends \yii\rest\ActiveController
{
    public $modelClass = 'common\models\Linhacarrinhos';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'only' => ['postlinhacarrinho', 'putlinhacarrinho', 'delete', 'getlinhascarrinho'], // Especifique as ações que requerem autenticação
        ];

        return $behaviors;
    }

    // GET /api/linhascarrinho/carrinho/{carrinho_id}
    public function actionGetlinhascarrinho($carrinhos_id)
    {
        return $this->modelClass::find()
            ->where(['carrinhos_id' => $carrinhos_id])
            ->all();
    }

    // POST /api/linhascarrinho   body: carrinho_id, produtos_id, quantidade
    public function actionPostlinhacarrinho()
    {
        $carrinhos_id = \Yii::$app->request->post('carrinhos_id');
        $produtos_id = \Yii::$app->request->post('produtos_id');
        $quantidade = (int) (\Yii::$app->request->post('quantidade') ?: 1);

        $produto = Produtos::findOne($produtos_id);
        if ($produto === null) {
            throw new \yii\web\NotFoundHttpException('Produto não encontrado.');
        }
        if ($quantidade < 1) {
            throw new \yii\web\BadRequestHttpException('A quantidade tem de ser pelo menos 1.');
        }

        // se o produto já está no carrinho, soma a quantidade
        $linha = $this->modelClass::findOne(['carrinho_id' => $carrinhos_id, 'produtos_id' => $produtos_id]);
        if ($linha === null) {
            $linha = new $this->modelClass;
            $linha->carrinho_id = $carrinhos_id;
            $linha->produtos_id = $produtos_id;
            $linha->quantidade = $quantidade;
        } else {
            $linha->quantidade += $quantidade;
        }

        // preço vem do produto, nunca do cliente
        $linha->precounitario = $produto->preco;
        $linha->total = $linha->precounitario * $linha->quantidade;

        if (!$linha->save()) {
            \Yii::$app->response->statusCode = 400;
            return $linha->errors;
        }

        \Yii::$app->response->statusCode = 201;
        return $linha;
    }

    // PUT /api/linhascarrinho/{id}   body: quantidade
    public function actionPutlinhacarrinho($id)
    {
        $linha = $this->modelClass::findOne($id);
        if ($linha === null) {
            throw new \yii\web\NotFoundHttpException('Linha não encontrada.');
        }

        $quantidade = (int) \Yii::$app->request->post('quantidade');
        if ($quantidade < 1) {
            throw new \yii\web\BadRequestHttpException('A quantidade tem de ser pelo menos 1. Para remover, usa DELETE.');
        }

        $linha->quantidade = $quantidade;
        $linha->total = $linha->precounitario * $quantidade;

        if (!$linha->save()) {
            \Yii::$app->response->statusCode = 400;
            return $linha->errors;
        }
        return $linha;
    }
}