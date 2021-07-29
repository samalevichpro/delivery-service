<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\Cors;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\filters\auth\HttpBasicAuth;
use app\controllers\BaseController;
use app\models\AddressForm;

class NpController extends BaseController {

    public static function allowedDomains() {
        return [
            getenv('CORS_ORIGIN_DOMAINS')
        ];
    }

    public function behaviors() {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['cities', 'warehouses', 'address'
                        ],
                        'allow' => true,
//                      'roles' => ['?'],
                    ],
                ],
            ],
            'corsFilter' => [
                'class' => \yii\filters\Cors::className(),
                'cors' => [
                    // restrict access to

                    'Origin' => static::allowedDomains(),
                    // Allow only POST and PUT methods
                    'Access-Control-Request-Method' => ['POST', 'GET', 'OPTIONS'],
                    // Allow only headers 'X-Wsse'
//                    'Access-Control-Request-Headers' => ['X-Wsse'],
                    'Access-Control-Request-Headers' => ['*'],
                    // Allow credentials (cookies, authorization headers, etc.) to be exposed to the browser
                    'Access-Control-Allow-Credentials' => true,
                    // Allow OPTIONS caching
                    'Access-Control-Max-Age' => 3600,
                    // Allow the X-Pagination-Current-Page header to be exposed to the browser.
                    'Access-Control-Expose-Headers' => ['X-Pagination-Current-Page'],
//                    'Content-Type' => 'application/json'
                ],
            ],
        ];
    }

    public function beforeAction($action) {
        $this->enableCsrfValidation = false;

        return parent::beforeAction($action);
    }

    public function actionCities() {
        $this->layout = 'json';
        $r['status'] = true;
        try {
            $dtype = AddressForm::DTYPE_NOVAPOSHTA_ID;
            $cls = AddressForm::$LIST_CLASSES[$dtype];

            $ds = new $cls(true);
            $ds->prepareAddress();

            $r['cities'] = $ds->list_cities;
        } catch (\Exception $ex) {
            $r['status'] = false;
        }
        return $this->render('@app/views/api/json', ['result' => $r]);
    }

    public function actionWarehouses() {
        $this->layout = 'json';
        $r['status'] = true;

        try {
            $dtype = AddressForm::DTYPE_NOVAPOSHTA_ID;
            $cls = AddressForm::$LIST_CLASSES[$dtype];
            $ds = new $cls(true);
            $ds->city_ref = Yii::$app->request->get('city_ref');
            $ds->prepareAddress(true);
            $r['warehouses'] = $ds->list_warehouses;
        } catch (\Exception $ex) {
            $r['status'] = false;
        }
        return $this->render('@app/views/api/json', ['result' => $r]);
    }

    public function actionAddress() {

        $this->layout = 'json';
        $r['status'] = true;

        try {

            $dtype = AddressForm::DTYPE_NOVAPOSHTA_ID;
            $cls = AddressForm::$LIST_CLASSES[$dtype];
            $ds = new $cls(true);
            $r['status'] = $ds->saveOnlyOrder();
        } catch (\Exception $ex) {
            $r['status'] = false;
        }

        return $this->render('@app/views/api/json', ['result' => $r]);
    }

}
