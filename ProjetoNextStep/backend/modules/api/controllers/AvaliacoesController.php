<?php
namespace backend\modules\api\controllers;

use yii\filters\auth\QueryParamAuth;

class AvaliacoesController extends \yii\rest\ActiveController
{
    public $modelClass = 'common\models\Avaliacoes';


    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'except' => ['index', 'view', 'getavaliacoesproduto'], // Estas ações são públicas
            'only' => ['postavaliacoes', 'putavaliacoes', 'delete', 'getavaliacoesuser', 'postavaliacoesproduto', 'putavaliacoesproduto', 'deleteavaliacoesproduto'], // Estas ações requerem autenticação
        ];

        return $behaviors;
    }

    // CRUD para Avaliações
    //URL: /api/avaliacoes
    public function actionPostavaliacoes()
    {
        $avaliacoesmodel = new $this->modelClass;

        $avaliacoesmodel->id = 0; // Auto-incremento
        $avaliacoesmodel->estrela = \Yii::$app->request->post('estrela');
        $avaliacoesmodel->produtos_id = \Yii::$app->request->post('produtos_id');
        $avaliacoesmodel->user_id = \Yii::$app->request->post('user_id');
        $avaliacoesmodel->dataCriacao = date('Y-m-d H:i:s'); // Adiciona a data de criação


        if (!$avaliacoesmodel->save()) {
            return $avaliacoesmodel->errors;
        }
        return $avaliacoesmodel;
    }

    // Atualizar avaliação por ID
    //URL: /api/avaliacoes/{id}
    public function actionPutavaliacoes($id)
    {
        $nova_estrela = \Yii::$app->request->post('estrela');
        $nova_dataCriacao = \Yii::$app->request->post('dataCriacao');

        $avaliacaomodel = new $this->modelClass;
        $recs = $avaliacaomodel::findOne($id);
        if ($recs) {
            $recs->estrela = $nova_estrela;
            $recs->dataCriacao = $nova_dataCriacao;
            if (!$recs->save()) {
                return $recs->errors;
            }
            return $recs;
        } else {
            throw new \yii\web\NotFoundHttpException('Avaliação não encontrada.');
        }
    }

    // Apagar avaliação por ID
    //URL: /api/avaliacoes/{id}
    public function actionDelete($id)
    {
        $avaliacaomodel = new $this->modelClass;
        $recs = $avaliacaomodel::deleteAll(['id' => $id]);
        return $recs;
    }

    //URL: /api/avaliacoes/user/{user_id}
    public function actionGetavaliacoesuser($user_id)
    {
        $avaliacoesmodel = $this->modelClass;

        $avaliacoes = $avaliacoesmodel::find()
            ->where(['user_id' => $user_id])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        return $avaliacoes;
    }

    // CRUD para avaliações por produto
    //URL: /api/avaliacoes/produto/{produtos_id}
    public function actionGetavaliacoesproduto($produtos_id)
    {
        $avaliacoesmodel = $this->modelClass;

        $avaliacoes = $avaliacoesmodel::find()
            ->where(['produtos_id' => $produtos_id])
            ->all();

        return $avaliacoes;
    }

    // Criar avaliação para uma produto específica
    //URL: api/avaliacoes/produto/{produtos_id}
    public function actionPostavaliacoesproduto($produtos_id)
    {
        $avaliacoesmodel = new $this->modelClass;

        $avaliacoesmodel->id = 0; // Auto-incremento
        $avaliacoesmodel->estrela = \Yii::$app->request->post('estrela');
        $avaliacoesmodel->produtos_id = $produtos_id;
        $avaliacoesmodel->user_id = \Yii::$app->request->post('user_id');
        $avaliacoesmodel->dataCriacao = date('Y-m-d H:i:s'); // Adiciona a data de criação

        if (!$avaliacoesmodel->save()) {
            \Yii::$app->response->statusCode = 400;
            return [
                'success' => false,
                'errors' => $avaliacoesmodel->errors
            ];
        }
        return $avaliacoesmodel;
    }

    // Atualizar avaliação específica para uma produto
    //URL: api/avaliacoes/produto/{produtos_id}/{id}
    public function actionPutavaliacoesproduto($produtos_id, $id)
    {
        $nova_estrela = \Yii::$app->request->post('estrela');
        $nova_dataCriacao = \Yii::$app->request->post('dataCriacao');
        $avaliacaomodel = new $this->modelClass;
        $recs = $avaliacaomodel::findOne(['id' => $id, 'produtos_id' => $produtos_id]);
        if ($recs) {
            $recs->estrela = $nova_estrela;
            $recs->dataCriacao = $nova_dataCriacao;
            if (!$recs->save()) {
                \Yii::$app->response->statusCode = 400;
                return [
                    'success' => false,
                    'errors' => $recs->errors
                ];
            }
            return $recs;
        } else {
            throw new \yii\web\NotFoundHttpException('Avaliação não encontrada para a produto especificada.');
        }
    }

    // Apagar avaliação específica para um produto
    //URL: api/avaliacoes/produto/{produtos_id}/{id}
    public function actionDeleteavaliacoesproduto($produtos_id, $id)
    {
        $avaliacaomodel = new $this->modelClass;
        $recs = $avaliacaomodel::deleteAll(['id' => $id, 'produtos_id' => $produtos_id]);
        return $recs;
    }
}