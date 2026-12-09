<?php

namespace frontend\controllers;

use common\models\Favoritos;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use Yii;
use common\models\Produtos;
/**
 * FavoritosController implements the CRUD actions for Favoritos model.
 */
class FavoritosController extends Controller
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
     * Lists all Favoritos models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $favoritos = Favoritos::find()
            ->with('produtos')
            ->where(['user_id' => Yii::$app->user->id]) // só do utilizador logado
            ->all();

        return $this->render('index', ['favoritos' => $favoritos]);
    }

    /**
     * Displays a single Favoritos model.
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
     * Creates a new Favoritos model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'Precisa de iniciar sessão para adicionar aos favoritos.');
            return $this->redirect(['/site/login']);
        }

        $produtoId = (int) Yii::$app->request->post('produto_id');
        $userId = Yii::$app->user->id;

        if (!Produtos::findOne($produtoId)) {
            Yii::$app->session->setFlash('error', 'Produto não encontrado.');
            return $this->redirect(Yii::$app->request->referrer ?: ['/site/index']);
        }

        // Se já é favorito, remove (toggle)
        $favorito = Favoritos::findOne([
            'produtos_id' => $produtoId,
            'user_id' => $userId,
        ]);

        if ($favorito) {
            $favorito->delete();
            Yii::$app->session->setFlash('success', 'Removido dos favoritos.');
        } else {
            $favorito = new Favoritos();
            $favorito->produtos_id = $produtoId;
            $favorito->user_id = $userId;

            if ($favorito->save()) {
                Yii::$app->session->setFlash('success', 'Adicionado aos favoritos!');
            } else {
                Yii::$app->session->setFlash('error', 'Erro ao adicionar aos favoritos.');
            }
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['/site/index']);
    }

    /**
     * Updates an existing Favoritos model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Favoritos model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Favoritos model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Favoritos the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Favoritos::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
