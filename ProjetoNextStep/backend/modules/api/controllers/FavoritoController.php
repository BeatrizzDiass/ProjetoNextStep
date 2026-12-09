<?php
namespace backend\modules\api\controllers;

use yii\filters\auth\QueryParamAuth;

class FavoritoController extends \yii\rest\ActiveController
{
    public $modelClass = 'common\models\Favoritos';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::class,
            'only' => ['postfavorito', 'delete', 'getfavoritosuser'], // Especifique as ações que requerem autenticação
            ];

        return $behaviors;
    }

    // Adicionar um novo produto aos favoritos
    ///api/favoritos
    //URL:
    public function actionPostfavorito()
    {
        $favoritomodel = new $this->modelClass;

        $favoritomodel->id = 0; // Defina como 0 para auto-incremento
        $favoritomodel->produtos_id = \Yii::$app->request->post('produtos_id');
        $favoritomodel->user_id = \Yii::$app->request->post('user_id');

        $favoritomodel->save();
        return $favoritomodel;

    }

    // Remover uma experiência dos favoritos
    //URL: DELETE /api/favoritos/{id}
    public function actionDelete($id)
    {
        $favoritomodel = new $this->modelClass;
        $recs = $favoritomodel::deleteAll(['id' => $id]);
        return $recs;
    }

    //URL: /api/favoritos/produto/{produtos_id}
    public function actionGetfavoritosproduto($produtos_id)
    {
        $favoritosmodel = $this->modelClass;

        $favoritos = $favoritosmodel::find()
            ->where(['produtos_id' => $produtos_id])
            ->all();

        return $favoritos;
    }

    public function actionGetfavoritosuser($user_id)
    {
        $favoritosmodel = $this->modelClass;

        $favoritos = $favoritosmodel::find()
            ->where(['user_id' => $user_id])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        return $favoritos;
    }
}