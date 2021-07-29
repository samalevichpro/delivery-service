<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use app\controllers\BaseController;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\AddressForm;
use app\models\User;

//use app\models\LoginForm;
//use app\models\ContactForm;

class ApiController extends BaseController {

    /**
     * {@inheritdoc}
     */
    public function behaviors() {
        return [
            'access' => [
                'class' => AccessControl::className(),
//                'only' => ['form'],
                'rules' => [
                    [
                        // 'create-book', 'order-new','upload-photo'
                        'actions' => ['change-delivery-type', 'change-delivery-city',
                            'internet-document-create', 'internet-document-delete',
                            'np-tracking', 'np-check-address'],
                        'allow' => true,
//                        'roles' => ['?'],
                        'matchCallback' => function ($rule, $action) {
                            return $this->verifyAccessToken();
                        }
                    ],
                ],
            ],
        ];
    }

    public function beforeAction($action) {
        $this->layout = 'json';
        if (in_array($action->id, ['internet-document-create', 'internet-document-delete'])) {
            $this->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

    /**
     * Изменение списка городов при смене типа доставки 
     * @return type
     */
    public function actionChangeDeliveryType() {

        $r = true;

        try {
            $result = [];
            $result['result']['status'] = true;

            $dtype = (int) Yii::$app->request->post('dtype');

            if ($dtype == AddressForm::DTYPE_NOVAPOSHTA_ID) {

                $cls = AddressForm::$LIST_CLASSES[$dtype];

                $address = new $cls();
                $address->prepareAddress();

                $result['result']['cities'] = $address->list_cities;
            }
        } catch (\Exception $ex) {
            $result = ['result' => ['status' => false]];
        }

        return $this->render('json', $result);
    }

    public function actionChangeDeliveryCity() {

        $r = true;

        try {
            $result = [];
            $result['result']['status'] = true;

            $dtype = (int) Yii::$app->request->post('dtype');

            $cls = AddressForm::$LIST_CLASSES[$dtype];

            $address = new $cls();
            $address->city_ref = Yii::$app->request->post('city_ref');
            $address->prepareAddress(true);

            $result['result']['warehouses'] = $address->list_warehouses;
        } catch (\Exception $ex) {
            $result = ['result' => ['status' => false]];
        }

        return $this->render('json', $result);
    }

//    public function actionSaveAddress() {
//        $r = false;
//        $dtype = (int) Yii::$app->request->post('dtype');
//
//        $form_name = (AddressForm::getListFormsName())[$dtype];
//
//        $cls = AddressForm::$LIST_CLASSES[$dtype];
//
//        $address = new $cls();
//        $address->scenario = AddressForm::$LIST_DELIVERY_TYPES_SCENARIO[$dtype];
////            $address->city_ref = Yii::$app->request->post('city_ref');
//        $address->prepareAddress(true);
//
//
//
//        if (Yii::$app->request->isPost && $address->load(Yii::$app->request->post())) {
//            $r = $address->validate();
//            $result['result']['errors'] = $address->errors;
//        }
//        
//        $result['result']['status'] = $r;
//
//
//        return $this->render('json', $result);
//    }

    /**
     *  удалить ЕН
     * @param type $param
     */
    public function actionInternetDocumentDelete() {

        $r = true;

        $dtype = (int) Yii::$app->request->get('dtype');

        $cls = AddressForm::$LIST_CLASSES[$dtype];

        $ds = new $cls();

        $params = $ds->deleteInternetDocument();
        return $this->render('json', ['result' => $params]);
    }

    /**
     *  создать накладную
     * 
     * 
     */
    public function actionInternetDocumentCreate() {

        $r = true;

        $dtype = (int) Yii::$app->request->get('dtype');

        $cls = AddressForm::$LIST_CLASSES[$dtype];

        $ds = new $cls();

        $params = $ds->createInternetDocument();

        return $this->render('json', ['result' => $params]);
    }

    /**
     *  пример готового запроса локально дебагером смотрим ответ НП http://127.0.0.1:8083/ru/OAql5enOYZnxaftDqcaOpMxcxNcLogF2/api/np-tracking?dtype=2&user_id=11823&order_type=7
     * @return type
     */
    public function actionNpTracking() {
        $r = true;

        $dtype = (int) Yii::$app->request->get('dtype');

        $cls = AddressForm::$LIST_CLASSES[$dtype];

        $ds = new $cls();

        $ds->getTracking(Yii::$app->user->id);

        return $this->render('json', ['result' => $r]);
    }

    /**
     * проверка актуальности REF города  и склада для новой почты
     * 
     */
    public function actionNpCheckAddress() {
        $r = false;

        $dtype = (int) Yii::$app->request->get('dtype');

        $cls = AddressForm::$LIST_CLASSES[$dtype];

        $ds = new $cls();

        $r = $ds->checkAddress();

        return $this->render('json', ['result' => $r]);
    }


}
