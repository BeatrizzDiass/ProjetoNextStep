<?php
namespace backend\modules\api\controllers;

use common\models\Linhacarrinhos;
use common\models\Produtos;
use yii\filters\auth\QueryParamAuth;

class EncomendaController extends \yii\rest\ActiveController
{
    public $modelClass = 'common\models\Encomendas';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'only' => ['postencomendas', 'delete', 'getencomendasuser'], // Ações que requerem autenticação
        ];

        return $behaviors;
    }


    // Criar encomenda
    // URL: POST /api/encomendas   body: carrinhos_id, metodopagamentos_id, user_id
    public function actionPostencomendas()
    {
        $carrinhos_id = \Yii::$app->request->post('carrinhos_id');

        $linhascarrinho = Linhacarrinhos::find()
            ->where(['carrinhos_id' => $carrinhos_id])
            ->all();

        if (empty($linhascarrinho)) {
            throw new \yii\web\BadRequestHttpException('O carrinho está vazio.');
        }

        // 1. verificar o stock de todos os produtos antes de mexer em qualquer coisa
        $total = 0;
        foreach ($linhascarrinho as $linha) {
            $produto = Produtos::findOne($linha->produtos_id);
            if ($produto === null) {
                throw new \yii\web\NotFoundHttpException('Produto não encontrado para a linha do carrinho.');
            }
            if ($produto->stock < $linha->quantidade) {
                throw new \yii\web\BadRequestHttpException('Stock insuficiente para o produto: ' . $produto->nome);
            }
            $total += $linha->total;
        }

        // 2. gravar a encomenda (total calculado no servidor)
        $encomendasmodel = new $this->modelClass;
        $encomendasmodel->dataEncomenda = date('Y-m-d H:i:s');
        $encomendasmodel->total = $total;
        $encomendasmodel->user_id = \Yii::$app->request->post('user_id');
        $encomendasmodel->metodopagamentos_id = \Yii::$app->request->post('metodopagamentos_id');
        $encomendasmodel->carrinhos_id = $carrinhos_id;

        if (!$encomendasmodel->save()) {
            \Yii::$app->response->statusCode = 400;
            return $encomendasmodel->errors;
        }

        // o carrinho fica fechado: as suas linhas passam a ser as desta encomenda
        \common\models\Carrinhos::updateAll(['estado' => 'pago'], ['id' => $carrinhos_id]);

        // 3. descontar o stock
        foreach ($linhascarrinho as $linha) {
            $produto = Produtos::findOne($linha->produtos_id);
            $produto->stock -= $linha->quantidade;
            $produto->save(false);
        }

        \Yii::$app->response->statusCode = 201;
        return $encomendasmodel;
    }

    // Apagar encomenda (repõe o stock)
    // URL: DELETE /api/encomendas/{id}
    public function actionDelete($id)
    {
        $encomenda = $this->modelClass::findOne($id);
        if ($encomenda === null) {
            throw new \yii\web\NotFoundHttpException('Encomenda não encontrada.');
        }

        // repor o stock com base nas linhas do carrinho da encomenda
        $linhascarrinho = Linhacarrinhos::find()
            ->where(['carrinhos_id' => $encomenda->carrinhos_id])
            ->all();

        foreach ($linhascarrinho as $linha) {
            $produto = Produtos::findOne($linha->produtos_id);
            if ($produto) {
                $produto->stock += $linha->quantidade;
                $produto->save(false);
            }
        }

        $encomenda->delete();

        \Yii::$app->response->statusCode = 204;
        return null;
    }

// Encomendas de um utilizador, com os produtos
// URL: GET /api/encomendas/user/{user_id}
    public function actionGetencomendasuser($user_id)
    {
        // cada utilizador só pode ver as suas encomendas
        if ((int) $user_id !== (int) \Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('Sem permissão.');
        }

        $encomendas = $this->modelClass::find()
            ->where(['user_id' => $user_id])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        $resultado = [];
        foreach ($encomendas as $encomenda) {
            $linhas = [];
            $linhascarrinho = Linhacarrinhos::find()
                ->where(['carrinhos_id' => $encomenda->carrinhos_id])
                ->all();

            foreach ($linhascarrinho as $linha) {
                $produto = Produtos::findOne($linha->produtos_id);
                $linhas[] = [
                    'produtos_id' => (int) $linha->produtos_id,
                    'produto_nome' => $produto ? $produto->nome : 'Produto removido',
                    'imagem' => $produto ? $produto->imagem : null,
                    'quantidade' => (int) $linha->quantidade,
                ];
            }

            $resultado[] = [
                'id' => (int) $encomenda->id,
                'dataEncomenda' => $encomenda->dataEncomenda,
                'total' => (float) $encomenda->total,
                'user_id' => (int) $encomenda->user_id,
                'metodopagamentos_id' => (int) $encomenda->metodopagamentos_id,
                'carrinhos_id' => (int) $encomenda->carrinhos_id,
                'linhas' => $linhas,
            ];
        }

        return $resultado;
    }
}