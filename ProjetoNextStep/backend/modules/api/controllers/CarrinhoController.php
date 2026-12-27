<?php
namespace backend\modules\api\controllers;

use common\models\Carrinhos;
use common\models\Encomendas;
use common\models\Linhacarrinhos;
use common\models\Produtos;
use yii\filters\auth\QueryParamAuth;

class CarrinhoController extends \yii\rest\ActiveController
{
    public $modelClass = 'common\models\Carrinhos';

    const ESTADO_ATIVO = 'ativo';
    const ESTADO_PAGO = 'pago';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'only' => [
                'getcarrinhouser',
                'postprodutocarrinho',
                'putprodutocarrinho',
                'deleteprodutocarrinho',
                'postfinalizar',
            ],
        ];

        return $behaviors;
    }

    // GET /api/carrinhos/user/{user_id}
    // Devolve o carrinho ATIVO do utilizador (cria um novo se não existir)
    public function actionGetcarrinhouser($user_id)
    {
        if ((int) \Yii::$app->user->id !== (int) $user_id) {
            throw new \yii\web\ForbiddenHttpException('Não podes ver o carrinho de outro utilizador.');
        }

        $carrinho = Carrinhos::findOne(['user_id' => $user_id, 'estado' => self::ESTADO_ATIVO]);

        if ($carrinho === null) {
            $carrinho = new Carrinhos();
            $carrinho->user_id = $user_id;
            $carrinho->estado = self::ESTADO_ATIVO;
            if (!$carrinho->save()) {
                \Yii::$app->response->statusCode = 400;
                return $carrinho->errors;
            }
        }

        return $this->formatarCarrinho($carrinho);
    }

// POST /api/carrinhos/{produtos_id}/produtos
    public function actionPostprodutocarrinho($id)
    {
        $produtos_id = (int) $id;
        $quantidade = (int) (\Yii::$app->request->post('quantidade') ?: 1);

        $produto = Produtos::findOne($produtos_id);
        if ($produto === null) {
            throw new \yii\web\NotFoundHttpException('Produto não encontrado.');
        }
        if ($quantidade < 1) {
            throw new \yii\web\BadRequestHttpException('A quantidade tem de ser pelo menos 1.');
        }
        if ($quantidade > $produto->stock) {
            throw new \yii\web\BadRequestHttpException('Stock insuficiente.');
        }

        $carrinho = Carrinhos::findOne(['user_id' => \Yii::$app->user->id, 'estado' => self::ESTADO_ATIVO]);

        if ($carrinho === null) {
            $carrinho = new Carrinhos();
            $carrinho->user_id = \Yii::$app->user->id;
            $carrinho->estado = self::ESTADO_ATIVO;
            if (!$carrinho->save()) {
                \Yii::$app->response->statusCode = 400;
                return $carrinho->errors;
            }
        }

        $linha = Linhacarrinhos::findOne(['carrinhos_id' => $carrinho->id, 'produtos_id' => $produtos_id]);
        if ($linha === null) {
            $linha = new Linhacarrinhos();
            $linha->carrinhos_id = $carrinho->id;
            $linha->produtos_id = $produtos_id;
            $linha->quantidade = $quantidade;
        } else {
            $linha->quantidade += $quantidade;
        }

        $linha->precounitario = (float) $produto->preco;
        $linha->total = $linha->precounitario * $linha->quantidade;

        if (!$linha->save()) {
            \Yii::$app->response->statusCode = 400;
            return $linha->errors;
        }


        \Yii::$app->response->statusCode = 201;
        return $this->formatarCarrinho($carrinho);
    }
    // PUT /api/carrinhos/{id}/produtos/{produtos_id}
    public function actionPutprodutocarrinho($id, $produtos_id)
    {
        $carrinho = $this->encontrarCarrinho($id);
        $quantidade = (int) \Yii::$app->request->post('quantidade');

        $linha = Linhacarrinhos::findOne(['carrinhos_id' => $carrinho->id, 'produtos_id' => $produtos_id]);
        if ($linha === null) {
            throw new \yii\web\NotFoundHttpException('Produto não está no carrinho.');
        }

        // quantidade 0 ou menos remove a linha
        if ($quantidade < 1) {
            $linha->delete();
        } else {
            $linha->quantidade = $quantidade;
            $linha->total = $linha->precounitario * $quantidade;
            if (!$linha->save()) {
                \Yii::$app->response->statusCode = 400;
                return $linha->errors;
            }
        }

        return $this->formatarCarrinho($carrinho);
    }

    // DELETE /api/carrinhos/{id}/produtos/{produtos_id}
    public function actionDeleteprodutocarrinho($id, $produtos_id)
    {
        $carrinho = $this->encontrarCarrinho($id);

        $apagadas = Linhacarrinhos::deleteAll(['carrinhos_id' => $carrinho->id, 'produtos_id' => $produtos_id]);
        if ($apagadas === 0) {
            throw new \yii\web\NotFoundHttpException('Produto não está no carrinho.');
        }

        return $this->formatarCarrinho($carrinho);
    }

    // POST /api/carrinhos/{id}/finalizar
    // Chamar quando a encomenda fica feita: o carrinho passa a 'pago'
    public function actionPostfinalizar($id)
    {
        try {
            $carrinho = $this->encontrarCarrinho($id);

            $linhas = Linhacarrinhos::findAll(['carrinhos_id' => $carrinho->id]);
            if (empty($linhas)) {
                throw new \yii\web\BadRequestHttpException('O carrinho está vazio.');
            }

            $total = 0;
            foreach ($linhas as $linha) {
                $total += $linha->total;
            }

            $encomenda = new Encomendas();
            $encomenda->dataEncomenda = date('Y-m-d H:i:s');
            $encomenda->total = $total;
            $encomenda->user_id = \Yii::$app->user->id;
            $encomenda->metodopagamentos_id = (int) \Yii::$app->request->post('metodopagamentos_id');
            $encomenda->carrinhos_id = $carrinho->id;

            if (!$encomenda->save()) {
                \Yii::$app->response->statusCode = 400;
                return $encomenda->errors;
            }

            $carrinho->estado = self::ESTADO_PAGO;
            if (!$carrinho->save()) {
                \Yii::$app->response->statusCode = 400;
                return $carrinho->errors;
            }

            return $this->formatarCarrinho($carrinho);
        } catch (\Throwable $e) {
            \Yii::$app->response->statusCode = 400;
            return ['erro' => $e->getMessage(), 'ficheiro' => $e->getFile(), 'linha' => $e->getLine()];
        }
    }
    // ---------- auxiliares ----------

    // só encontra carrinhos ativos que pertencem ao utilizador autenticado
    private function encontrarCarrinho($id)
    {
        $carrinho = Carrinhos::findOne([
            'id' => $id,
            'user_id' => \Yii::$app->user->id,
            'estado' => self::ESTADO_ATIVO,
        ]);
        if ($carrinho === null) {
            throw new \yii\web\NotFoundHttpException('Carrinho não encontrado ou já não está ativo.');
        }
        return $carrinho;
    }

    // devolve o carrinho com as linhas e o total calculado no servidor
    private function formatarCarrinho($carrinho)
    {
        $linhas = [];
        $total = 0;

        foreach (Linhacarrinhos::find()->where(['carrinhos_id' => $carrinho->id])->all() as $linha) {
            $produto = Produtos::findOne($linha->produtos_id);
            $preco = $produto ? (float) $produto->preco : 0;
            $subtotal = $preco * $linha->quantidade;
            $total += $subtotal;

            $linhas[] = [
                'produtos_id' => $linha->produtos_id,
                'nome' => $produto->nome ?? null,
                'preco' => $preco,
                'quantidade' => $linha->quantidade,
                'subtotal' => $subtotal,
            ];
        }

        return [
            'id' => $carrinho->id,
            'user_id' => $carrinho->user_id,
            'estado' => $carrinho->estado,
            'linhas' => $linhas,
            'total' => $total,
        ];
    }
}