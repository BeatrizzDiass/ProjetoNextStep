<?php

namespace frontend\controllers;

use common\models\Comentarios;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use Yii;
use common\models\User;
use common\models\Produtos;

/**
 * ComentariosController implements the CRUD actions for Comentarios model.
 */
class ComentariosController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Comentarios models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $comentarios = Comentarios::find()
            ->with('produtos')
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        return $this->render('index', ['comentarios' => $comentarios]);
    }

    /**
     * Displays a single Comentarios model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Comentarios model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/site/login']);
        }

        $model = new Comentarios();

        if ($model->load(Yii::$app->request->post())) {
            $model->produtos_id = $id;
            $model->user_id = Yii::$app->user->id;
            $model->dataCriacao = date('Y-m-d H:i:s');

            if ($model->save()) {
                Yii::$app->session->setFlash(
                    'success',
                    'Comentário adicionado com sucesso!'
                );
            } else {
                Yii::$app->session->setFlash(
                    'error',
                    'Erro ao guardar comentário.'
                );
            }
        }

        return $this->redirect(['/produtos/view', 'id' => $id]);
    }

    /**
     * Updates an existing Comentarios model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/site/login']);
        }

        $model = $this->findModel($id);

        // Só o autor pode editar
        if ($model->user_id != Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('Não tem permissão para editar este comentário.');
        }

        if (Yii::$app->request->isPost) {
            $descricao = trim((string) Yii::$app->request->post('descricao'));

            if ($descricao !== '') {
                $model->descricao = $descricao;

                if ($model->hasAttribute('dataCriacao')) {
                    $model->dataCriacao = date('Y-m-d H:i:s');
                }

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Comentário atualizado com sucesso!');
                } else {
                    Yii::$app->session->setFlash('error', 'Erro ao atualizar comentário.');
                }
            } else {
                Yii::$app->session->setFlash('error', 'O comentário não pode estar vazio.');
            }
        }

        return $this->redirect(['/produtos/view', 'id' => $model->produtos_id]);
    }


    /**
     * Deletes an existing Comentarios model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/site/login']);
        }

        $model = $this->findModel($id);

        // Só o autor pode apagar
        if ($model->user_id != Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('Não tem permissão para remover este comentário.');
        }

        $produtoId = $model->produtos_id;
        $model->delete();

        Yii::$app->session->setFlash('success', 'Comentário removido com sucesso!');

        return $this->redirect(['/produtos/view', 'id' => $produtoId]);
    }

    /**
     * Finds the Comentarios model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Comentarios the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Comentarios::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
