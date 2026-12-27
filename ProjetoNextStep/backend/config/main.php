<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [
        'api' => [
            'class' => 'backend\modules\api\ModuleAPI',
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ]
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],

        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [

                //produtos
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/produto'],
                    'pluralize' => true,
                    'extraPatterns' => [
                        'GET filtrados' => 'getprodutosfiltrados',
                    ],
                ],

                //marcas
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/marca'],
                    'pluralize' => true,
                    'extraPatterns' => [
                        'GET nome/<nomecategoria>' => 'pesquisarpornome',
                    ],
                ],

                //categorias
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/categoria'],
                    'pluralize' => true,
                    'extraPatterns' => [
                        'GET nome/<nomecategoria>' => 'pesquisarpornome',
                    ],
                ],

                //Métodos de pagamento
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/metodopagamento'],
                    'pluralize' => true,
                    'extraPatterns' => [
                        // Pesquisar por nome do método de pagamento
                        'GET nome/<metodopagamento>' => 'pesquisarpornome', //actionPesquisarpornome
                    ],
                ],
                //Avaliações
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/avaliacoes'],
                    'pluralize' => false,
                    'extraPatterns' => [
                        //criar, editar e eliminar avaliações
                        'POST' => 'postavaliacoes',
                        'PUT <id:\d+>' => 'putavaliacoes',
                        'DELETE <id:\d+>' => 'delete',

                        //avaliações por utilizador
                        'GET user/<user_id:\d+>' => 'getavaliacoesuser',

                        //avaliações por produtos
                        'GET produto/<produtos_id:\d+>' => 'getavaliacoesproduto',
                        'POST produto/<produtos_id:\d+>' => 'postavaliacoesproduto',
                        'PUT produto/<produtos_id:\d+>/<id:\d+>' => 'putavaliacoesproduto',
                        'DELETE produto/<produtos_id:\d+>/<id:\d+>' => 'deleteavaliacoesproduto',
                    ],
                ],

                //Comentários
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/comentario'],
                    'pluralize' => true,
                    'extraPatterns' => [
                        //criar, editar e eliminar comentários
                        'POST' => 'postcomentarios',
                        'PUT <id:\d+>' => 'putcomentario',
                        'DELETE <id:\d+>' => 'delete',

                        //comentários por produto
                        'GET produto/<produtos_id:\d+>' => 'getcomentariosproduto',
                        'POST produto/<produtos_id:\d+>' => 'postcomentariosproduto',
                        'PUT produto/<produtos_id:\d+>/<id:\d+>' => 'putcomentariosproduto',
                        'DELETE produto/<produtos_id:\d+>/<id:\d+>' => 'deletecomentariosproduto',

                        //comentários por utilizador
                        'GET user/<user_id:\d+>' => 'getcomentariosuser',

                    ],
                ],

                //Favoritos
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/favorito'],
                    'pluralize' => true,
                    'extraPatterns' => [
                        //criar e eliminar favoritos
                        'POST' => 'postfavorito',  //actionPostfavorito
                        'DELETE <id:\d+>' => 'delete', //actionDelete

                        //favoritos por produto
                        'GET produto/<produtos_id:\d+>' => 'getfavoritosproduto',

                        //favoritos por utilizador
                        'GET user/<user_id:\d+>' => 'getfavoritosuser',
                    ],
                ],

//Encomendas
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/encomenda'],
                    'pluralize' => true,
                    'extraPatterns' => [
                        'POST' => 'postencomendas',
                        'DELETE <id:\d+>' => 'deleteencomenda',
                        'GET user/<user_id:\d+>' => 'getencomendasuser',
                    ],
                ],
//Carrinhos
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/carrinho'],
                    'pluralize' => true,
                    'extraPatterns' => [
                        // ver o carrinho de um utilizador (cria se não existir)
                        'GET user/<user_id:\d+>' => 'getcarrinhouser',

                        // produtos no carrinho
                        'POST <id:\d+>/produtos' => 'postprodutocarrinho',
                        'PUT <id:\d+>/produtos/<produtos_id:\d+>' => 'putprodutocarrinho',
                        'DELETE <id:\d+>/produtos/<produtos_id:\d+>' => 'deleteprodutocarrinho',

                        'POST <id:\d+>/finalizar' => 'postfinalizar',
                    ],
                ],

//Linhas do carrinho
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/linhacarrinho'],
                    'pluralize' => false,
                    'extraPatterns' => [
                        'GET carrinho/<carrinhos_id:\d+>' => 'getlinhascarrinho',
                    ],
                ],


                //Users
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/user'],
                    'pluralize' => true,
                    'extraPatterns' => [
                        //obter e atualizar dados do utilizador autenticado
                        'GET me' => 'me', //actionMe
                        'PUT me' => 'putme', //actionPutMe
                    ],
                ],

                //Autenticação
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/auth'],
                    'pluralize' => false,
                    'extraPatterns' => [
                        //login, registo e recuperação de password
                        'POST login' => 'login',
                        'POST register' => 'register',
                        // 'POST recover' => 'recover',
                    ],
                ],
            ],
        ],
    ],
    'params' => $params,
];
