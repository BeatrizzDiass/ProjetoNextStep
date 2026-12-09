<?php

namespace backend\controllers;

use common\models\Carrinhos;
use common\models\Categorias;
use common\models\Comentarios;
use common\models\Encomendas;
use common\models\Favoritos;
use common\models\Linhacarrinhos;
use common\models\LoginForm;
use common\models\Marcas;
use common\models\MetodoPagamentos;
use common\models\Produtos;
use common\models\User;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index', [
            'carrinhosCount' => Carrinhos::find()->count(),
            'categoriasCount' => Categorias::find()->count(),
            'comentariosCount' => Comentarios::find()->count(),
            'encomendasCount' => Encomendas::find()->count(),
            'favoritosCount' => Favoritos::find()->count(),
            'linhacarrinhosCount' => Linhacarrinhos::find()->count(),
            'marcasCount' => Marcas::find()->count(),
            'metodopagamentosCount' => MetodoPagamentos::find()->count(),
            'produtosCount' => Produtos::find()->count(),
            'userCount' => User::find()->count(),
        ]);
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
