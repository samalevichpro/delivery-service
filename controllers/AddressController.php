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

class AddressController extends BaseController {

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
                        'actions' => ['form'],
                        'allow' => true,
//                        'roles' => ['?'],
                        'matchCallback' => function ($rule, $action) {
                            return (!Yii::$app->user->isGuest || $this->verifyAccessToken());
                        }
                    ],
                ],
            ],
        ];
    }

    public function actionIndex() {

        exit();


//        $adressForm = new AddressForm();
//        
//        $adressForm->prepareAddress();
//        
//        foreach ($adressForm->list_cities as $city){
//            print_r($city);
//            echo "<br>";
//        }
//        return $this->render('index');
    }

    /**
     * 
     * @return type
     */
    public function actionForm() {

        $user_id = Yii::$app->request->get('user_id');

        $token = Yii::$app->request->get('access_token');


        if (Yii::$app->request->isPost) {


            foreach (AddressForm::$LIST_CLASSES as $name) {
                $arr_name = explode('\\', $name);
                $form_name = end($arr_name);

                if (isset($_POST[$form_name])) {
                    $dtype = Yii::$app->request->post($form_name)['delivery_type'];
                    break;
                }
            }
        } else {
            $dtype = Yii::$app->request->get('dtype', AddressForm::DTYPE_NOVAPOSHTA_ID);
        }

        $cls = AddressForm::$LIST_CLASSES[$dtype];

        $address = new $cls();

        if (Yii::$app->request->isPost) {
            if ($address->load(Yii::$app->request->post())) {

                $address->warehouse_name = htmlentities($address->warehouse_name, ENT_QUOTES, "UTF-8");
                $address->city_name = htmlentities($address->city_name, ENT_QUOTES, "UTF-8");
                $address->region_name = htmlentities($address->region_name, ENT_QUOTES, "UTF-8");
                $address->delivery_info = htmlentities($address->delivery_info, ENT_QUOTES, "UTF-8");
                $address->recipient_firstname = htmlentities($address->recipient_firstname, ENT_QUOTES, "UTF-8");
                $address->recipient_middlename = htmlentities($address->recipient_middlename, ENT_QUOTES, "UTF-8");
                $address->recipient_lastname = htmlentities($address->recipient_lastname, ENT_QUOTES, "UTF-8");

                $address->scenario = AddressForm::$LIST_DELIVERY_TYPES_SCENARIO[$dtype];
                $address->prepareAddress();

                if ($address->validate()) {
                    if ($address->save($user_id)) {
                        return $this->redirect($address->url_referrer);
                    }
                }
            }
        } else {

            $address->scenario = AddressForm::$LIST_DELIVERY_TYPES_SCENARIO[$dtype];
            $address->prepareAddress();

            $address->url_referrer = Yii::$app->request->referrer.urldecode(Yii::$app->request->get('back_url'));

//            $address->delivery = Yii::$app->request->get('order_dd','');
//            $address->recipient_lastname = Yii::$app->request->get('recipient_ln','');
//            $address->recipient_middlename = Yii::$app->request->get('recipient_mn','');
//            $address->recipient_firstname = Yii::$app->request->get('recipient_fn','');
//            $address->recipient_phone = Yii::$app->request->get('recipient_ph','');
//            $address->np_recipient_ref = Yii::$app->request->get('recipient_np_ref','');
//            $address->np_recipient_contact_ref = Yii::$app->request->get('recipient_np_contact_ref','');
        }

        $address->warehouse_name = html_entity_decode($address->warehouse_name, ENT_QUOTES, "UTF-8");
        $address->city_name = html_entity_decode($address->city_name, ENT_QUOTES, "UTF-8");
        $address->region_name = html_entity_decode($address->region_name, ENT_QUOTES, "UTF-8");
        $address->delivery_info = html_entity_decode($address->delivery_info, ENT_QUOTES, "UTF-8");
        $address->recipient_firstname = html_entity_decode($address->recipient_firstname, ENT_QUOTES, "UTF-8");
        $address->recipient_middlename = html_entity_decode($address->recipient_middlename, ENT_QUOTES, "UTF-8");
        $address->recipient_lastname = html_entity_decode($address->recipient_lastname, ENT_QUOTES, "UTF-8");

        return $this->render('form', ['address' => $address]);
    }

}

?>