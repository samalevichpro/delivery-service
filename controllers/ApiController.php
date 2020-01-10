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
                        'actions' => ['change-delivery-type', 'change-delivery-city', 'internet-document-create', 'internet-document-delete'],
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

//        \app\models\AddressNovaposhtaForm::setCacheCounterpartyContactPerson();
//        $result['result']['status'] = $r;
//        sleep(20);
//        return $this->render('json', $result);
        /*

          $dtype = (int) Yii::$app->request->get('dtype');

          $cls = AddressForm::$LIST_CLASSES[$dtype];

          $ds = new $cls();
          $r = $ds->np->model('Counterparty')->save(
          [
          "FirstName" => "Сергей",
          "MiddleName" => "Викторович",
          "LastName" => "Леоненко",
          "Description" => "Сергей Викторович Леоненко",
          "Phone" => "380958989863",
          "Email" => "sergey.leonenko@gmail.com",
          "CounterpartyType" => "PrivatePerson",
          "CounterpartyProperty" => "Recipient"
          ]
          );




          //            $ds->prepareAddress();
          //
          $contacts = $ds->np
          ->model('Counterparty')
          ->method('getCounterparties')
          ->params(['CounterpartyProperty' => 'Recipient'])
          ->execute();

          //            $ds->createInternetDocument();
          //            $recipientInfo = $ds->np->getCounterparties();
          //            $np->printMarkings()
          //
          //             public $delivery_type;
          //    public $city_ref;
          //    public $city_name;
          //    public $warehouse_ref;
          //    public $warehouse_name;
          //    public $delivery;
         */
    }

    public function _actionInternetDocumentSave() {

        $dtype = (int) Yii::$app->request->post('dtype');

        $token = Yii::$app->params['novaposhta_v2_key'];
        $np = new \LisDev\Delivery\NovaPoshtaApi2(
                Yii::$app->params['novaposhta_v2_key'], Yii::$app->language, // Язык возвращаемых данных: ru (default) | ua | en
                FALSE, // При ошибке в запросе выбрасывать Exception: FALSE (default) | TRUE
                'curl' // Используемый механизм запроса: curl (defalut) | file_get_content
        );

        // Получение всех отправителей
        $senderInfo = $np->getCounterparties('Sender', 1, '', '');
// Выбор отправителя в конкретном городе (в данном случае - в первом попавшемся)
        $sender = $senderInfo['data'][0];
// Информация о складе отправителя
        $senderWarehouses = $np->getWarehouses($sender['City']);

//
//        $result = $np
//                ->model('Address')
//                ->method('getSettlements')
//                ->params(['SettlementRef' => ])
//                ->execute();
//        $data = $np->getWarehouses('db5c891b-391c-11dd-90d9-001a92567626');
//        $r = null;
//        if ($data['success'] && count($data['data']))
//        foreach ($data['data'] as $it){
//            if ( $it['Ref'] == '2bb8cebe-e1c2-11e3-8c4a-0050568002cf' ){
//                $r = $it;
//                break;
//            }
//        }
//        
//
//        exit();
//        
//        
//        $result = $np
//	->model('Имя_модели')
//	->method('Имя_метода')
//	->params(array(
//		'Имя_параметра_1' => 'Значение_параметра_1',
//		'Имя_параметра_2' => 'Значение_параметра_2',
//	))
//	->execute();


        $result = $np->newInternetDocument(
                // Данные отправителя
                array(
                    'Sender' => true,
                    // Данные пользователя
//                    'FirstName' => $sender['FirstName'],
//                    'MiddleName' => $sender['MiddleName'],
//                    'LastName' => $sender['LastName'],
                    // Вместо FirstName, MiddleName, LastName можно ввести зарегистрированные ФИО отправителя или название фирмы для юрлиц
                    // (можно получить, вызвав метод getCounterparties('Sender', 1, '', ''))
                    'Description' => $sender['Description'],
                    // Необязательное поле, в случае отсутствия будет использоваться из данных контакта
                    // 'Phone' => '0631112233',
                    // Город отправления
                    // 'City' => 'Белгород-Днестровский',
                    // Область отправления
                    // 'Region' => 'Одесская',
                    'CitySender' => $sender['City'],
                    // Отделение отправления по ID (в данном случае - в первом попавшемся)
                    'SenderAddress' => $senderWarehouses['data'][0]['Ref'],
                // Отделение отправления по адресу
                // 'Warehouse' => $senderWarehouses['data'][0]['DescriptionRu'],
                ),
                // Данные получателя
                array(
                    'FirstName' => 'Сергій',
                    'MiddleName' => 'Вікторович',
                    'LastName' => 'Леоненко',
                    'Phone' => '380958989863',
                    'City' => 'Шостка',
                    'Region' => 'Сумська',
                    'Warehouse' => 'Відділення №4 (до 30 кг): вул. Бульварна (ран. Орджонікідзе), 1',
                    'CounterpartyType' => 'PrivatePerson',
                    'CityRecipient' => "e221d64c-391c-11dd-90d9-001a92567626",
                    'RecipientAddress' => "fcbd936b-1c79-11e4-acce-0050568002cf",
                    'Recipient' => ''
                ),
                array(
                    // Дата отправления
                    'DateTime' => date('d.m.Y'),
                    // Тип доставки, дополнительно - getServiceTypes()
                    'ServiceType' => 'WarehouseWarehouse',
                    // Тип оплаты, дополнительно - getPaymentForms()
                    'PaymentMethod' => 'Cash',
                    // Кто оплачивает за доставку
                    'PayerType' => 'Recipient',
                    // Стоимость груза в грн
                    'Cost' => '300',
                    // Кол-во мест
                    'SeatsAmount' => '1',
                    // Описание груза
                    'Description' => 'TEST ORDER PHOTOBOOK',
                    // Тип доставки, дополнительно - getCargoTypes
                    'CargoType' => 'Cargo',
                    // Вес груза
                    'Weight' => '10',
                    // Объем груза в куб.м.
                    'VolumeGeneral' => '0.5',
                    // Обратная доставка
                    'BackwardDeliveryData' => array(
                        array(
                            // Кто оплачивает обратную доставку
                            'PayerType' => 'Recipient',
                            // Тип доставки
                            'CargoType' => 'Money',
                            // Значение обратной доставки
                            'RedeliveryString' => 4552,
                        )
                    )
                )
        );


        print_r($result);
        echo $result;
        $r = false;
    }

}
