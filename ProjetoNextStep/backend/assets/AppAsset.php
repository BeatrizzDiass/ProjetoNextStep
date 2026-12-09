<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Main backend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $css = [
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css',
        'https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css',
        'css/adminlte.min.css',
        'css/site.css',
    ];

    public $js = [
        // Ordem importa: Popper -> Bootstrap -> OverlayScrollbars -> AdminLTE
        [
            'https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js',
            'position' => \yii\web\View::POS_END,
        ],
        [
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js',
            'position' => \yii\web\View::POS_END,
        ],
        [
            'https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js',
            'position' => \yii\web\View::POS_END,
        ],
        [
            'js/adminlte.min.js',
            'position' => \yii\web\View::POS_END,
        ],
    ];

    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
    ];
}