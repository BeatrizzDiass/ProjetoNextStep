<?php

namespace frontend\controllers;

use common\models\Carrinhos;
use common\models\Linhacarrinhos;
use common\models\Produtos;
use common\models\Encomendas;
use common\models\Linhaencomendas;
use common\models\MetodoPagamentos;
use Yii;
use yii\web\Controller;

class CarrinhosController extends Controller
{

    public function beforeAction($action)
    {
        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'Faz login primeiro.');
            $this->redirect(['/site/login'])->send();
            return false;
        }
        return parent::beforeAction($action);
    }

    protected function getCarrinho()
    {
        $carrinho = Carrinhos::findOne([
            'user_id' => Yii::$app->user->id,
            'estado' => 'ativo',   // ajusta ao nome/valor real da tua coluna
        ]);

        if ($carrinho === null) {
            $carrinho = new Carrinhos();
            $carrinho->user_id = Yii::$app->user->id;
            $carrinho->estado = 'ativo';
            $carrinho->save();
        }

        return $carrinho;
    }

    public function actionIndex()
    {
        $carrinho = $this->getCarrinho();
        $linhas = Linhacarrinhos::findAll(['carrinhos_id' => $carrinho->id]);
        $metodos = MetodoPagamentos::find()->all();

        return $this->render('index', [
            'linhas' => $linhas,
            'metodos' => $metodos,
        ]);
    }

    public function actionAdicionar()
    {
        $produtoId = (int) Yii::$app->request->post('produto_id');
        $quantidade = max(1, (int) Yii::$app->request->post('quantidade', 1));

        $produto = Produtos::findOne($produtoId);
        if (!$produto) {
            return $this->redirect(['index']);
        }

        $carrinho = $this->getCarrinho();

        $linha = Linhacarrinhos::findOne([
            'carrinhos_id' => $carrinho->id,
            'produtos_id' => $produtoId,
        ]);

        // ---- validação do stock (aqui) ----
        $jaNoCarrinho = $linha ? $linha->quantidade : 0;

        if ($jaNoCarrinho + $quantidade > $produto->stock) {
            Yii::$app->session->setFlash('error', 'Quantidade superior ao stock disponível.');
            return $this->redirect(Yii::$app->request->referrer ?: ['index']);
        }
        // -----------------------------------

        if (!$linha) {
            $linha = new Linhacarrinhos();
            $linha->carrinhos_id = $carrinho->id;
            $linha->produtos_id = $produtoId;
            $linha->quantidade = 0;
        }

        $linha->quantidade += $quantidade;
        $linha->precounitario = $produto->preco;
        $linha->total = $linha->quantidade * $produto->preco;

        if (!$linha->save()) {
            Yii::$app->session->setFlash('error', json_encode($linha->errors));
        }

        return $this->redirect(['index']);
    }

    public function actionRemover($id)
    {
        $carrinho = $this->getCarrinho();
        $linha = Linhacarrinhos::findOne(['id' => $id, 'carrinhos_id' => $carrinho->id]);
        if ($linha) {
            $linha->delete();
        }
        return $this->redirect(['index']);
    }

    public function actionFinalizar()
    {
        $carrinho = $this->getCarrinho();
        $linhas = Linhacarrinhos::findAll(['carrinhos_id' => $carrinho->id]);

        if (empty($linhas)) {
            return $this->redirect(['index']);
        }

        $total = 0;
        foreach ($linhas as $l) {
            $total += $l->total;
        }

        $encomenda = new Encomendas();
        $encomenda->user_id = Yii::$app->user->id;
        $encomenda->metodopagamentos_id = Yii::$app->request->post('metodopagamentos_id');
        $encomenda->total = $total;
        $encomenda->dataEncomenda = date('Y-m-d H:i:s');
        $encomenda->carrinhos_id = $carrinho->id;
        // se o teu modelo tiver coluna de data, acrescenta aqui com o nome certo

        if (!$encomenda->save()) {
            Yii::$app->session->setFlash('error', json_encode($encomenda->errors));
            return $this->redirect(['index']);
        }


        // descontar o stock
        foreach ($linhas as $l) {
            $produto = $l->produtos;
            $produto->stock -= $l->quantidade;
            $produto->save(false);
        }

        // fecha o carrinho; o próximo "adicionar" cria um novo
        $carrinho->estado = 'pago';
        $carrinho->save();

        Yii::$app->session->setFlash('success', 'Encomenda realizada!');
        return $this->redirect(['/site/index']);
    }
}