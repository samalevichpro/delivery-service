<?php

namespace app\models;

use Yii;
use app\models\AddressForm;
use yii\helpers\ArrayHelper;

/**
 * ContactForm is the model behind the contact form.
 */
class AddressNovaposhtaForm extends AddressForm {
    /*
      Формы собственности
      {
      "Ref": "7f0f3516-2519-11df-be9a-000c291af1b3",
      "Description": "ПК",
      "FullName": "Производственный кооператив"
      },
      {
      "Ref": "7f0f3515-2519-11df-be9a-000c291af1b3",
      "Description": "ГП",
      "FullName": "Государственное предприятие"
      },
      {
      "Ref": "7f0f3518-2519-11df-be9a-000c291af1b3",
      "Description": "КП",
      "FullName": "Коммунальное предприятие"
      },
      {
      "Ref": "10d78dad-2352-11e2-83ab-d4ae52ab9fab",
      "Description": "КО",
      "FullName": "Коммандитное общество"
      },
      {
      "Ref": "361b83db-886e-11e1-a146-0026b97ed48a",
      "Description": "ПАО",
      "FullName": "Публичное акционерное общество"
      },
      {
      "Ref": "9252696e-2202-11e4-acce-0050568002cf",
      "Description": "ПИИ",
      "FullName": "Предприятие с иностранными инвестициями"
      },
      {
      "Ref": "7f0f3519-2519-11df-be9a-000c291af1b3",
      "Description": "ЧП",
      "FullName": "Частное предприятие (не частный предприниматель)"
      },
      {
      "Ref": "b0b2c790-8920-11e1-8429-0026b97ed48a",
      "Description": "ЧАО",
      "FullName": "Акционерное общество (ПАО, ЧАО, ОАО, ЗАО)"
      },
      {
      "Ref": "7f0f3514-2519-11df-be9a-000c291af1b3",
      "Description": "ПО",
      "FullName": "Полное общество"
      },
      {
      "Ref": "7f0f351a-2519-11df-be9a-000c291af1b3",
      "Description": "СП",
      "FullName": "Совместное предприятие"
      },
      {
      "Ref": "7f0f351c-2519-11df-be9a-000c291af1b3",
      "Description": "ОДО",
      "FullName": ", Общество с дополнительной ответственностью"
      },
      {
      "Ref": "7f0f351d-2519-11df-be9a-000c291af1b3",
      "Description": "ООО",
      "FullName": ", Общество с ограниченной ответственностью"
      },
      {
      "Ref": "7f0f3517-2519-11df-be9a-000c291af1b3",
      "Description": "ФХ",
      "FullName": "Фермерское хозяйство"
      },
      {
      "Ref": "7f0f351e-2519-11df-be9a-000c291af1b3",
      "Description": "ФЛП (СПД)",
      "FullName": "Физ. Лицо-предприниматель (только частный предприниматель)"
      }
     */

    public $np;

//    const CACHE_ADDRESS_AREAS = 'address_areas';
    const CACHE_ADDRESS_REGIONS = 'address_novaposhta_regions';
    const CACHE_ADDRESS_CITIES = 'address_novaposhta_cities';
    const CACHE_ADDRESS_WAREHOUSES = 'address_novaposhta_warehouses_';
    const CACHE_SENDER = 'novaposhta_sender';
    const PAYER_TYPE_RECIPIENT = 0;
    const PAYER_TYPE_SENDER = 1;

    static $LIST_PAYER_TYPE = [
        self::PAYER_TYPE_RECIPIENT => 'Recipient',
        self::PAYER_TYPE_SENDER => 'Sender'
    ];

    public function __construct($console_app = false) {

        parent::__construct();

        $this->delivery_type = self::DTYPE_NOVAPOSHTA_ID;

        if (!$console_app && !Yii::$app->request->isPost) {

            if (!$this->getParamsFromOrder()) {
                $this->city_ref = Yii::$app->request->get('city_ref');
                $this->warehouse_ref = Yii::$app->request->get('warehouse_ref');
            }
        }
        $token = Yii::$app->params['novaposhta_v2_key'];
        $this->np = new \LisDev\Delivery\NovaPoshtaApi2(
                Yii::$app->params['novaposhta_v2_key'], Yii::$app->language, // Язык возвращаемых данных: ru (default) | ua | en
                FALSE, // При ошибке в запросе выбрасывать Exception: FALSE (default) | TRUE
                'curl' // Используемый механизм запроса: curl (defalut) | file_get_content
        );
    }

    public function beforeValidate() {

        if (!empty($this->city_name) && !empty($this->city_ref)) {
            if (isset($this->data_cities[$this->city_ref])) {

                $r_city = trim($this->city_name) == $this->data_cities[$this->city_ref]['name'];

                if ($r_city) {
//htmlentities($address->recipient_middlename, ENT_QUOTES, "UTF-8")
                    $r_warehouse = ( isset($this->data_warehouses[$this->warehouse_ref]['name']) && (trim($this->warehouse_name) == $this->data_warehouses[$this->warehouse_ref]['name']));
//                    $r_warehouse = ( isset($this->data_warehouses[$this->warehouse_ref]['name']) && (trim(htmlentities( $this->warehouse_name, ENT_QUOTES, "UTF-8")) == htmlentities($this->data_warehouses[$this->warehouse_ref]['name'], ENT_QUOTES, "UTF-8") ));
                } else {
                    $r_city = false;
                }
            } else {

                $r_city = false;
            }
        } else {
            ;
            $r_city = false;
        }

        if ($r_city && $r_warehouse) {

            return parent::beforeValidate();
        } else {
            if (!$r_city)
                $this->addError('city_ref', Yii::t('app','Выберите город из выпадающего списка'));
            if (isset($r_warehouse) && !$r_warehouse)
                $this->addError('warehouse_ref', Yii::t('app','Выберите склад из выпадающего списка'));
            return false;
        }
    }

    public function checkAddress() {
        $r = false;
        $this->data_cities = Yii::$app->cache->getOrSet(self::CACHE_ADDRESS_CITIES, function () {
            return $this->setCacheCities();
        }, self::CACHE_ADDRESS_DURATION_MONTH);

        if (isset($this->data_cities[$this->city_ref])) {
            $cache_name = 'npwh_' . $this->city_ref;

            $this->data_warehouses = Yii::$app->cache->getOrSet($cache_name, function () {
                return $this->setCacheWarehouses();
            }, self::CACHE_ADDRESS_DURATION_DAY);

            $r = isset($this->data_warehouses[$this->warehouse_ref]);
        }

        return $r;
    }

    public function prepareAddress($only_warehouses = false) {

        if ($only_warehouses)
            goto warehouses;


        $this->data_cities = Yii::$app->cache->getOrSet(self::CACHE_ADDRESS_CITIES, function () {
            return $this->setCacheCities();
        }, self::CACHE_ADDRESS_DURATION_MONTH);
        $this->list_cities = [];
        if (count($this->data_cities)) {
            foreach ($this->data_cities as $ref => $it) {

                $this->list_cities[] = ['value' => $it['name'], 'label' => $it['name'], 'label_ru' => $it['name_ru'], 'id' => $ref];

                if ($ref == $this->city_ref) {
                    $this->city_name = $it['name'];

                    $this->data_regions = Yii::$app->cache->getOrSet(self::CACHE_ADDRESS_REGIONS, function () {
                        return $this->setCacheRegions();
                    }, self::CACHE_ADDRESS_DURATION_MONTH);

                    $this->region_name = $this->data_regions[$it['region_ref']]['name'];
                }
            }
        }

        warehouses:
        if ($this->city_ref) {
//            $cashe_name = self::CACHE_ADDRESS_WAREHOUSES . '_' . $this->city_ref ; 

            $cache_name = 'npwh_' . $this->city_ref;

            $this->data_warehouses = Yii::$app->cache->getOrSet($cache_name, function () {
                return $this->setCacheWarehouses();
            }, self::CACHE_ADDRESS_DURATION_DAY);

            $this->list_warehouses = [];

            if (count($this->data_warehouses)) {
                foreach ($this->data_warehouses as $ref => $it) {
                    $this->list_warehouses[] = ['value' => $it['name'], 'label' => $it['name'], 'label_ru' => $it['name_ru'], 'id' => $ref];

                    if ($ref == $this->warehouse_ref) {
                        $this->warehouse_name = $it['name'];
                    }
                }
            }
        }
    }

    protected function setCacheRegions() {

        $areas = $this->np
                ->model('Address')
                ->method('getAreas')
                ->execute();

        if ($areas['success'] && count($areas['data'])) {
            $r = [];
            foreach ($areas['data'] as $it) {
                $r[$it['Ref']] = ['name' => $it['Description'], 'areas_center' => $it['AreasCenter']];
            }
            return $r;
//            return ArrayHelper::map($cities['data'], 'Ref', 'DescriptionRu');
        } else {
            return [];
        }
    }

    protected function setCacheCities() {

        $cities = $this->np
                ->model('Address')
                ->method('getCities')
                ->execute();
        if ($cities['success'] && count($cities['data'])) {
            $r = [];
            foreach ($cities['data'] as $it) {
                $r[$it['Ref']] = ['name' => $it['Description'], 'name_ru' => $it['DescriptionRu'], 'region_ref' => $it['Area']];
            }
            return $r;
//            return ArrayHelper::map($cities['data'], 'Ref', 'DescriptionRu');
        } else {
            return [];
        }
    }

    protected function setCacheWarehouses() {

//        $warehouses = $this->np
//                ->model('Address')
//                ->method('getWarehouses')
//                ->execute();

        $warehouses = $this->np->getWarehouses($this->city_ref);

        if ($warehouses['success'] && count($warehouses['data'])) {
            $r = [];
            foreach ($warehouses['data'] as $it) {
                $r[$it['Ref']] = ['name' => $it['Description'], 'name_ru' => $it['DescriptionRu']];
            }
            return $r;
//            return ArrayHelper::map($warehouses['data'], 'Ref', 'DescriptionRu');
        } else {
            return [];
        }
    }

    public function setCacheSender() {

        // Получение всех отправителей
        $senderInfo = $this->np->getCounterparties('Sender', 1, '', '');
// Выбор отправителя в конкретном городе (в данном случае - в первом попавшемся)
        $sender = $senderInfo['data'][0];
// Информация о складе отправителя
        $senderWarehouses = $this->np->getWarehouses($sender['City']);
        $fullName = $sender['Description'];
        $senderCounterpartyExisting = $this->np->getCounterparties('Sender', 1, $fullName, $sender['City']);
        // Copy user to the selected city if user doesn't exists there
        if ($senderCounterpartyExisting['data'][0]['Ref']) {
            // Counterparty exists
            $sender['Sender'] = $senderCounterpartyExisting['data'][0]['Ref'];
            $contactSender = $this->np->getCounterpartyContactPersons($sender['Sender']);
            $sender['ContactSender'] = $contactSender['data'][0]['Ref'];
            $sender['SendersPhone'] = $contactSender['data'][0]['Phones'];
//                $sender['SendersPhone'] = $sender['Phone'] ? $sender['Phone'] : $contactSender['data'][0]['Phones'];
        }

        return [
            "CitySender" => $sender['City'],
            "Sender" => $sender['Ref'],
            "SenderAddress" => $senderWarehouses['data'][0]['Ref'],
            "ContactSender" => $sender['ContactSender'],
            "SendersPhone" => $sender['SendersPhone'],
        ];
    }

    public function organizationGetContactPersons() {

//           $ref = '9f28c871-e6d7-11e5-a70c-005056801333';
        $page = 1;
        $ref = $this->np_recipient_ref;
//        $dataContacts = $this->np->getContactPersons($ref, $page);
        $dataContacts = $this->np->getCounterpartyContactPersons($ref);
        if ($dataContacts['success']) {
//            $found = false;
            foreach ($dataContacts['data'] as $dc) {
                if ($dc['Phones'] == $this->recipient_phone && $dc['LastName'] == $this->recipient_lastname && $dc['FirstName'] == $this->recipient_firstname && $dc['MiddleName'] == $this->recipient_middlename) {
//                    $found = true;
                    return $dc['Ref'];
//                    $this->np_recipient_contact_ref = $dc['Ref'];
//                    $user->np_recipient_contact_ref = $dc['Ref'];

                    break;
                }
            }
        }
        return null;
    }

    public function saveRecipient($counterpartyType = 'PrivatePerson') {

        $removables = array("-", " ", "(", ")");
        $this->recipient_phone = str_replace($removables, "", $this->recipient_phone);

        if ($counterpartyType == 'PrivatePerson') {
//            $recipient['FirstName'] = $this->recipient_firstname;
//            $recipient['MiddleName'] = $this->recipient_middlename;
//            $recipient['LastName'] = $this->recipient_lastname;
            $recipient['FirstName'] = html_entity_decode($this->recipient_firstname, ENT_QUOTES, "UTF-8");
            $recipient['MiddleName'] = html_entity_decode($this->recipient_middlename, ENT_QUOTES, "UTF-8");
            $recipient['LastName'] = html_entity_decode($this->recipient_lastname, ENT_QUOTES, "UTF-8");

            $recipient['Phone'] = $this->recipient_phone;
        } else {
            $recipient['FirstName'] = 'Ющак Володимир Миколайович';
            $recipient['OwnershipForm'] = '7f0f351d-2519-11df-be9a-000c291af1b3';
        }

        $recipient['Email'] = '';

        $recipient['CounterpartyType'] = $counterpartyType;
        $recipient['CounterpartyProperty'] = "Recipient";

        $recipientCounterparty = $this->np->model('Counterparty')->save($recipient);

        if ($recipientCounterparty['success']) {

            $recipient['Recipient'] = $recipientCounterparty['data'][0]['Ref'];
            if ($counterpartyType == 'PrivatePerson') {
                $recipient['ContactRecipient'] = $recipientCounterparty['data'][0]['ContactPerson']['data'][0]['Ref'];
            }
//            else {
//                $contacts = $this->np
//                        ->model('Counterparty')
//                        ->method('getCounterpartyContactPerson')
//                        ->params(['Ref' => $recipient['Recipient']])
//                        ->execute();
//
//            }
            return [$recipient['Recipient'], $recipient['ContactRecipient']];
        } else {

            foreach ($recipientCounterparty['errorCodes'] as $ecode)
                if ($ecode == '20000100552') {
                    $this->addError('recipient_phone', 'Неверно указан номер телефона.');
                }
            return [null, null];
        }
    }

    public function getRecipient() {
//        $recipient['CounterpartyProperty'] = 'Recipient';
////        $recipient['RecipientsPhone'] = '380958989863';
//        $recipient['CityRecipient'] = $this->city_ref;
//
//        $recipient['CityRef'] = $recipient['CityRecipient'];
//        $recipient['RecipientAddress'] = $this->warehouse_ref;
//
//        $recipient['FirstName'] = 'Сергей';
//        $recipient['MiddleName'] = 'Викторович';
//        $recipient['LastName'] = 'Леоненко';
//        $recipient['Phone'] = '380958989863';
//        $recipient['Email'] = 'sergey.leonenko@gmail.com';
//        $recipient['CounterpartyType'] = 'PrivatePerson';
//        $recipient['CounterpartyProperty'] = "Recipient";
//
//        $recipientCounterparty = $this->np->model('Counterparty')->save($recipient);
//        $recipient['Recipient'] = $recipientCounterparty['data'][0]['Ref'];
//        $recipient['ContactRecipient'] = $recipientCounterparty['data'][0]['ContactPerson']['data'][0]['Ref'];
//
//        return [
//            "CityRecipient" => $recipient['CityRecipient'],
//            "Recipient" => $recipient['Recipient'],
//            "RecipientAddress" => $recipient['RecipientAddress'],
//            "ContactRecipient" => $recipient['ContactRecipient'],
//            "RecipientsPhone" => $recipient['Phone']
//        ];

        return [
            "CityRecipient" => $this->city_ref,
            "Recipient" => $this->np_recipient_ref,
            "RecipientAddress" => $this->warehouse_ref,
            "ContactRecipient" => $this->np_recipient_contact_ref,
            "RecipientsPhone" => $this->recipient_phone
        ];
    }

    public function verifyPostomat() {
        $r = $this->np->getWarehouses($this->city_ref);
        if ($r['success'] && count($r['data'])) {
            foreach ($r['data'] as $it) {
                if ($it['Ref'] == $this->warehouse_ref && $it['CategoryOfWarehouse'] == 'Postomat') {
                    return true;
                }
            }
        }
        return false;
    }

    public function deleteInternetDocument() {
        $result = $this->np
                ->model('InternetDocument')
                ->method('delete')
                ->params(['DocumentRefs' => $this->np_ref])
                ->execute();

        return $result;
    }

    public function createInternetDocument() {


        $sender = Yii::$app->cache->getOrSet(self::CACHE_SENDER, function () {
            return $this->setCacheSender();
        }, self::CACHE_ADDRESS_DURATION_DAY);

        if ((bool)getenv('SENDER_REPLACE_ADDRESS')){
         
             $sender["CitySender"] = getenv('CITY_SENDER') ;                      
            $sender["SenderAddress"] = getenv('SENDER_ADDRESS') ; 
        }
        
        $recipient = $this->getRecipient();

        $params = [
// Тип плательщика
            "PayerType" => self::$LIST_PAYER_TYPE[$this->np_payer_type],
// Форма оплаты getenv('NOVAPOSHTA_V2_PAYMENT_METHOD')  Формы оплаты  Безналичный расчет->NonCash  Наличный расчет->Cash  
            "PaymentMethod" =>  $this->np_payer_type == self::PAYER_TYPE_RECIPIENT ?  'Cash' : 'NonCash',
            "DateTime" => date('d.m.Y'),
// Тип груза
            "CargoType" => getenv('NOVAPOSHTA_V2_CARGO_TYPE'),
// Технология доставки            
            "ServiceType" => getenv('NOVAPOSHTA_V2_SERVICE_TYPE'),
// Текстовое поле, вводиться для доп. описания             
            "Description" => "Поліграфічна продукція",
// Целое число, объявленная стоимость            
            "Cost" => getenv('NOVAPOSHTA_V2_COST')
        ];
        if ($this->verifyPostomat() && $this->seat == 1) {
// Параметр груза для каждого места отправления
            $params["OptionsSeat"][] = [
// Объем одного места отправления
                "volumetricVolume" => $this->volume_general,
// Ширина одного места отправления
                "volumetricWidth" => $this->volumetric_width,
// Длина одного места отправления            
                "volumetricLength" => $this->volumetric_length,
// Высота одного места отправления            
                "volumetricHeight" => $this->volumetric_height,
// Фактический вес
                "weight" => $this->weight];
        } else {
            // Объем общий, м.куб (min - 0.0004), 
            $params["VolumeGeneral"] = $this->volume_general;
// min - 0,1 Вес фактический, кго            
            $params["Weight"] = $this->weight;
// Целое число, количество мест отправления            
            $params["SeatsAmount"] = $this->seat;
        }

        if ($this->np_backward_delivery_f) {
            $params["BackwardDeliveryData"] = [
                ["PayerType" => "Recipient",
                    "CargoType" => "Money",
                    "RedeliveryString" => "$this->np_backward_delivery_cash"
                ]
            ];

            $params["Cost"] = $this->np_backward_delivery_cash;
        }




//"BackwardDeliveryData": [
//{
//"PayerType": " Sender або Recipient ",
//"CargoType": "Money",
//"RedeliveryString": "4552"
//} ],
//        $aparams = json_encode($params);
//        exit();

        $result = $this->np
                ->model('InternetDocument')
                ->method('save')
                ->params(array_merge($params, $sender, $recipient))
                ->execute();

        return $result;
    }

    public static function setCacheCounterpartyContactPerson() {

        $token = Yii::$app->params['novaposhta_v2_key'];
//        $np = new \LisDev\Delivery\NovaPoshtaApi2(
        $np = new \app\models\helpers\NovaPoshta(
                Yii::$app->params['novaposhta_v2_key'], Yii::$app->language, // Язык возвращаемых данных: ru (default) | ua | en
                FALSE, // При ошибке в запросе выбрасывать Exception: FALSE (default) | TRUE
                'curl' // Используемый механизм запроса: curl (defalut) | file_get_content
        );

        $ref = '6e287ea5-3884-11e6-a54a-005056801333';
        $ref = '5b78b008-791e-11e7-8ba8-005056881c6b';
        $ref = 'f481b599-de77-11e7-becf-005056881c6b';
        $ref = '9f28c871-e6d7-11e5-a70c-005056801333';

        $page = 1;
//        
//        $d = $np
//                    ->model('Counterparty')
//                    ->method('getCounterpartyContactPerson')
//                    ->params(['Ref' => $ref , 'Page' => $page])
//                    ->execute();
        $d = $np->getContactPersons($ref, $page);
//         $d = $np->getCounterpartyContactPersons($ref);

        echo print_r($d, true);

//
//        $page = 0;
//
//        $contactperson = [];
//
//        $continue = true;
//        while ($continue) {
//            $contactperson = $np
//                    ->model('Counterparty')
//                    ->method('getCounterpartyContactPerson')
//                    ->params(['Page' => $page])
//                    ->execute();
//            echo print_r($contactperson, true);
//            if ($contactperson['success'] && count($contactperson['data'])) {
//
//                echo print_r($contactperson, true);
//                $page++;
//            } else {
//                $continue = false;
//            }
//        }
    }

    public static function setCacheCounterparties() {

        $token = Yii::$app->params['novaposhta_v2_key'];
        $np = new \LisDev\Delivery\NovaPoshtaApi2(
                Yii::$app->params['novaposhta_v2_key'], Yii::$app->language, // Язык возвращаемых данных: ru (default) | ua | en
                FALSE, // При ошибке в запросе выбрасывать Exception: FALSE (default) | TRUE
                'curl' // Используемый механизм запроса: curl (defalut) | file_get_content
        );

        $counterparties = [];
        $contactpersons = [];

        $continue_c = true;

        $page_c = 1;

        while ($continue_c) {

            $counterparties = $np
                    ->model('Counterparty')
                    ->method('getCounterparties')
                    ->params(['CounterpartyProperty' => 'Recipient', 'Page' => $page_c])
                    ->execute();

//            echo print_r($counterparties, true);

            if ($counterparties['success'] && count($counterparties['data'])) {
                foreach ($counterparties['data'] as $key => $it) {
                    echo 'Counterparty' . PHP_EOL;

//                    if ($it['CounterpartyType'] == 'PrivatePerson') {
                    echo print_r($it, true) . PHP_EOL;

                    $page_p = 1;
                    $continue_p = true;
                    while ($continue_p) {

//                            $contactpersons = $np
//                                    ->model('Counterparty')
//                                    ->method('getCounterpartyContactPerson')
//                                    ->params(['Ref' => $it['Ref'], 'Page' => $page_p])
//                                    ->execute();
                        $contactpersons = $np->getContactPersons($it['Ref'], $page_p);

                        if (!empty($contactpersons))
                            echo print_r($contactpersons['Info'], true) . PHP_EOL;
                        $continue_p = false;
//                            if ( !empty($contactpersons) && $contactpersons['success'] && count($contactpersons['data'])) {
//                                echo 'ContactPerson' . PHP_EOL;
//                                foreach ($contactpersons['data'] as $it_p) {
//                                    
//                                    echo print_r($it_p, true) . PHP_EOL;
//                                }
//
//                                $page_p++;
//                            } else {
//                                $continue_p = false;
//                            }
                    }
//                    }
                }
                $page_c++;
                $continue_c = false;
            } else {

                $continue_c = false;
            }

//            while ($continue_p) {
//                
//            }
        }
    }

    public function getTracking($id_user = 0) {

        $sendingEds = \app\models\OrderSendingEds::find()
                ->select(['id', 'np_ref', 'np_int_doc_number', 'status', 'delivery_type', 'np_tracking_status_code', 'np_tracking_status', 'delivery_recipient_phone', 'np_tracking_checktime'])
                ->where(['delivery_type' => self::DTYPE_NOVAPOSHTA_ID])
//                ->andWhere(["OR",['status' => \app\models\OrderSendingEds::STATUS_READY],
//                    ['status' => \app\models\OrderSendingEds::STATUS_DONE,[ '<=', 'np_tracking_status_code',]]])
                ->andWhere("status = " . \app\models\OrderSendingEds::STATUS_READY . " OR ( status = " . \app\models\OrderSendingEds::STATUS_DONE . " AND np_tracking_status_code NOT IN (9,10,11,106))")
        ;

        if ($id_user) {
            $sendingEds->andWhere(['id_user' => $id_user]);
        }

        $data = $sendingEds->all();

        if (count($data)) {

            $group_key = 0;
            $group_total = 0;
            $group_size = 100;
            $documents_group[$group_key] = [];
            $models = [];

            foreach ($data as $key => $model) {
                if ($group_total >= $group_size) {
                    $group_total = 0;
                    $group_key++;
                    $documents_group[$group_key] = [];
                }
                $documents_group[$group_key][$group_total] = ["DocumentNumber" => $model->np_int_doc_number, "Phone" => $model->delivery_recipient_phone];
                $models[$model->np_int_doc_number] = & $data[$key];
                $group_total++;
            }

//            
//            $documents_group[$group_key][$group_total] = ["DocumentNumber" => '20400158218085', "Phone" => '380681599955'];
//            $group_total++;
//	
//            $documents_group[$group_key][$group_total] = ["DocumentNumber" => '20400158213726', "Phone" => '380509879556'];
//            $group_total++;
//            
//            
//            $documents_group[$group_key][$group_total] = ["DocumentNumber" => '20400157967091', "Phone" => '380669933998'];
//            $group_total++;


            foreach ($documents_group as $documents) {

                $tracking = $this->np
                        ->model('TrackingDocument')
                        ->method('getStatusDocuments')
                        ->params(['Documents' => $documents])
                        ->execute();
//                break;
                if (isset($tracking['success']) && $tracking['data'] && $tracking['success'] && count($tracking['data'])) {
                    foreach ($tracking['data'] as $it) {
                        $m = $models[$it['Number']];
                        $m->np_tracking_status_code = $it['StatusCode'];
                        $m->np_tracking_status = htmlentities($it['Status'], ENT_QUOTES, "UTF-8");
                        if (isset($it['ScheduledDeliveryDate'])) {
                            $m->np_scheduled_delivery_date = $it['ScheduledDeliveryDate'];
                        }

//                        if (empty($m->np_int_doc_createtime))
//                            $m->np_int_doc_createtime = new \yii\db\Expression('NOW()');

                        $m->np_tracking_checktime = new \yii\db\Expression('NOW()');

                        $m->save();
                    }
                }
            }
        }
    }

    public function saveOnlyOrder() {
        $r = false;
        $this->getParamsFromOrder();
        if ($this->checkAddress()) {


//         if ($userPb->np_recipient_type == self::NP_RTYPE_ORGANIZATION) {
//                $this->np_recipient_type = self::NP_RTYPE_ORGANIZATION;
//                $this->np_recipient_ref = $user->np_recipient_ref;
//                $this->np_recipient_contact_ref = $this->organizationGetContactPersons();
//                
//            } else {
            if ($this->np_recipient_type == self::NP_RTYPE_PRIVATEPERSON) {
                $model = $this->getOrderModel();

                if (empty($this->np_recipient_ref) || $this->np_recipient_ref != Yii::$app->request->get('recipient_np_ref', '')) {
                    list ($this->np_recipient_ref, $this->np_recipient_contact_ref) = $this->saveRecipient();
                }

                $model->np_recipient_ref = $this->np_recipient_ref;
                $model->np_recipient_contact_ref = $this->np_recipient_contact_ref;
                $r = $model->save();
            }
        }
        return $r;
    }

}
