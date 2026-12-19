<?php
namespace backend\modules\api\controllers;

use yii\filters\auth\QueryParamAuth;

class ComentarioController extends \yii\rest\ActiveController
{
    public $modelClass = 'common\models\Comentarios';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'except' => ['index', 'view', 'getcomentariosproduto'], // Estas ações são públicas
            'only' => ['postcomentarios', 'putcomentario', 'delete', 'postcomentariosproduto', 'putcomentariosproduto', 'deletecomentariosproduto'],
        ];

        return $behaviors;
    }

    //CRUD Comentarios
    //URL: api/comentario
    public function actionPostcomentarios()
    {
        $comentariosmodel = new $this->modelClass;

        $comentariosmodel->id = 0;
        $comentariosmodel->descricao = \Yii::$app->request->post('descricao');
        $comentariosmodel->dataCriacao = \Yii::$app->request->post('dataCriacao');
        $comentariosmodel->produtos_id = \Yii::$app->request->post('produtos_id');
        $comentariosmodel->user_id = \Yii::$app->request->post('user_id');

        $comentariosmodel->save();
        return $comentariosmodel;


    }

    // URL: /api/comentario/user/{user_id}
    public function actionGetcomentariosuser($user_id)
    {
        $comentariosmodel = $this->modelClass;

        $comentarios = $comentariosmodel::find()
            ->where(['user_id' => $user_id])
            ->all();

        return $comentarios;
    }


    // Ver um comentário específico
    // URL: api/comentario/{id}
    public function actionView($id)
    {
        $comentario = $this->modelClass::findOne($id);

        if ($comentario === null) {
            throw new \yii\web\NotFoundHttpException('Comentário não encontrado.');
        }

        return $comentario;
    }

    //Atualizar comentário
    //URL: api/comentario/{id}
    public function actionPutcomentario($id)
    {
        $novo_comentario =\Yii::$app->request->post('descricao');
        $nova_dataCriacao =\Yii::$app->request->post('dataCriacao');
        $comentariomodel = new $this->modelClass;
        $recs = $comentariomodel::findOne($id);
        if ($recs) {
            $recs->descricao = $novo_comentario;
            $recs->dataCriacao = $nova_dataCriacao;
            $recs->save();
            return $recs;
        }
        else{
            throw new \yii\web\NotFoundHttpException('Comentário não encontrado.');
        }
    }


    //Apagar comentário
    //URL: api/comentario/{id}
    public function actionDelete($id)
    {
        $comentariomodel = new $this->modelClass;
        $recs = $comentariomodel::deleteAll(['id' => $id]);
        return $recs;
    }



    //CRUD Comentarios por produto
    //URL: api/comentario/produto/{produtos_id}
    public function actionGetcomentariosproduto($produtos_id)
    {
        $comentariosmodel = $this->modelClass;

        $comentarios = $comentariosmodel::find()
            ->where(['produtos_id' => $produtos_id])
            ->all();

        return $comentarios;
    }

    //Criar comentário para uma produto
    //URL: api/comentario/produto/{produtos_id}
    public function actionPostcomentariosproduto($produtos_id)
    {
        $comentariosmodel = new $this->modelClass;

        try {

            // Preencher os campos
            $comentariosmodel->id = 0;
            $comentariosmodel->descricao = \Yii::$app->request->post('descricao');
            $comentariosmodel->dataCriacao = \Yii::$app->request->post('dataCriacao') ?: date('Y-m-d H:i:s');
            $comentariosmodel->produtos_id = $produtos_id;
            $comentariosmodel->user_id = \Yii::$app->request->post('user_id') ?: 3; // Default

            // Validar antes de guardar
            if (!$comentariosmodel->validate()) {
                \Yii::error('Validation errors: ' . json_encode($comentariosmodel->errors), 'comentario');
                throw new \yii\web\UnprocessableEntityHttpException(json_encode($comentariosmodel->errors));
            }

            $comentariosmodel->save(false);

            return $comentariosmodel;

        } catch (\Exception $e) {
            \Yii::error('Error: ' . $e->getMessage(), 'comentario');
            throw $e;
        }
    }


    //Atualizar comentário de uma produto
    //URL: api/comentario/produto/{produtos_id}/{id}
    public function actionPutcomentariosproduto($produtos_id, $id)
    {
        $novo_comentario =\Yii::$app->request->post('descricao');
        $nova_dataCriacao =\Yii::$app->request->post('dataCriacao');
        $comentariomodel = new $this->modelClass;
        $recs = $comentariomodel::findOne(['id' => $id, 'produtos_id' => $produtos_id]);

        if ($recs) {
            $recs->descricao = $novo_comentario;
            $recs->dataCriacao = $nova_dataCriacao;
            $recs->save();
        }
        else{
            throw new \yii\web\NotFoundHttpException('Comentário não encontrado para o produto especificado.');
        }
    }


    //Apagar comentário de uma produto
    //URL: api/comentario/produto/{produtos_id}/{id}
    public function actionDeletecomentariosproduto($produtos_id, $id)
    {
        $comentariomodel = new $this->modelClass;
        $recs = $comentariomodel::deleteAll(['id' => $id, 'produtos_id' => $produtos_id]);
        return $recs;
    }
}