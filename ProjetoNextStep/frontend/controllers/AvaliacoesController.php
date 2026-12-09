<?php

namespace frontend\controllers;

use common\models\Avaliacoes;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * AvaliacoesController implements the CRUD actions for Avaliacoes model.
 */
class AvaliacoesController extends Controller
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
     * Lists all Avaliacoes models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $avaliacoes = Avaliacoes::find()
            ->with('produtos')
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        return $this->render('index', ['avaliacoes' => $avaliacoes]);
    }

    /**
     * Displays a single Avaliacoes model.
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
     * Creates a new Avaliacoes model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($id)
    {
        $model = new Avaliacoes();
        $model->produtos_id = $id;
        $model->user_id = Yii::$app->user->id;
        $model->dataCriacao = date('Y-m-d H:i:s');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Avaliação publicada!');
        } else {
            Yii::$app->session->setFlash('error', 'Erro: ' . json_encode($model->errors));
        }

        return $this->redirect(['/produtos/view', 'id' => $id]);
    }

    /**
     * Updates an existing Avaliacoes model.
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
            throw new \yii\web\ForbiddenHttpException('Não tem permissão para editar esta avaliação.');
        }

        if (Yii::$app->request->isPost) {
            $estrela = (int) Yii::$app->request->post('estrela');

            if ($estrela >= 1 && $estrela <= 5) {
                $model->estrela = $estrela;

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Avaliação atualizada com sucesso!');
                } else {
                    Yii::$app->session->setFlash('error', 'Erro: ' . json_encode($model->errors));
                }
            } else {
                Yii::$app->session->setFlash('error', 'Classificação inválida.');
            }
        }

        return $this->redirect(['/produtos/view', 'id' => $model->produtos_id]);
    }

    /**
     * Deletes an existing Avaliacoes model.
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
     * Finds the Avaliacoes model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Avaliacoes the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Avaliacoes::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
