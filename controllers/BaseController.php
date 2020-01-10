<?php
namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\AddressForm;
use app\models\User;

//use app\models\LoginForm;
//use app\models\ContactForm;

class BaseController extends Controller {
    

    public function actions() {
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

    protected function verifyAccessToken() {
        $r = false;
        $token = Yii::$app->request->get('access_token');
        $user_id = Yii::$app->request->get('user_id');
        $data_token = User::authByAccessToken($token, $user_id);

        if ($data_token) {

            $user_id = Yii::$app->request->get('user_id');

            $guest = Yii::$app->user->isGuest;
            $user_id_sess = Yii::$app->user->id;
            if (Yii::$app->user->isGuest || $user_id != Yii::$app->user->id) {

                $identity = User::findOne($user_id);
                if ($identity) {

                    Yii::$app->getUser()->login($identity, 3600 * 24 * 30);
                    $r = true;
                }
            } else {
                $r = true;
            }
        }


        return $r;
    }
}