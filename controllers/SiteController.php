<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
//                    'logout' => ['post'],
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
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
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
        $this->layout = 'json';
        echo 'START INDEX'; 
        
        exit();
        
        
        $dtype = \app\models\AddressForm::DTYPE_NOVAPOSHTA_ID ;

        $cls = \app\models\AddressForm::$LIST_CLASSES[$dtype];

        $ds = new $cls();
        
//          $senderInfo = $ds->np->getCounterparties('Sender', 1, '', '');
          $senderInfo = $ds->np->getCounterparties('Sender');
          print_r($senderInfo);
          echo '<hr>';
          
          print_r($ds->np->getCounterpartyAddresses($senderInfo['data'][0]['Ref']));
//        $sender = $ds->setCacheSender() ; 
        
        
        exit();
        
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
