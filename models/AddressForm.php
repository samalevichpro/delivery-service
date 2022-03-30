<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use app\models\User;
use app\models\UserPb;
use app\models\helpers\Utils;

/**
 * ContactForm is the model behind the contact form.
 */
class AddressForm extends Model {

    const SCENARIO_ANOTHER_METHOD = 'another';
    const SCENARIO_NOVAPOSHTA = 'novaposhta';
    const SCENARIO_INTL = 'intl';
    //    30 days = 3600 * 24 * 30 = 2592000 sec.
    const CACHE_ADDRESS_DURATION_MONTH = 2592000;
//    1 day = 3600 * 24  = 2592000 sec.
    const CACHE_ADDRESS_DURATION_DAY = 86400;
    const DTYPE_NOVAPOSHTA_NAME = '"Нова Пошта" - Украина';
    const DTYPE_ANOTHER_METHOD_NAME = 'Другой способ доставки / "Нова Пошта" адресная доставка';
    const DTYPE_INTL_NAME = 'Международная доставка';

    static $LIST_CLASSES = [
        self::DTYPE_NOVAPOSHTA_ID => '\app\models\AddressNovaposhtaForm',
        self::DTYPE_ANOTHER_METHOD_ID => '\app\models\AddressAnothermethodForm',
        self::DTYPE_INTL_ID => '\app\models\AddressIntlForm',
    ];

    const DTYPE_IGNORE = -1;
    const DTYPE_NOT_ASSIGNED = 0;
    const DTYPE_ANOTHER_METHOD_ID = 1;
    const DTYPE_NOVAPOSHTA_ID = 2;
    const DTYPE_INTL_ID = 3;
//    const DELIVERY_TYPE_UKRPOSHTA = ; 
//    
//COMMENT ON COLUMN ro_pb.user.np_recipient_type  IS '0 - Частное лицо >> PrivatePerson; 1 - Организация >> Organization';    
    const NP_RTYPE_PRIVATEPERSON = 0;
    const NP_RTYPE_ORGANIZATION = 1;

    static $LIST_RECIPIENT_TYPE = [
        self::NP_RTYPE_PRIVATEPERSON => 'PrivatePerson',
        self::NP_RTYPE_ORGANIZATION => 'Organization'
    ];
    static $LIST_DELIVERY_TYPES = [
        self::DTYPE_NOVAPOSHTA_ID => self::DTYPE_NOVAPOSHTA_NAME,
        self::DTYPE_ANOTHER_METHOD_ID => self::DTYPE_ANOTHER_METHOD_NAME,
        self::DTYPE_INTL_ID => self::DTYPE_INTL_NAME
    ];
    static $LIST_DELIVERY_TYPES_SCENARIO = [
        self::DTYPE_NOVAPOSHTA_ID => self::SCENARIO_NOVAPOSHTA,
        self::DTYPE_ANOTHER_METHOD_ID => self::SCENARIO_ANOTHER_METHOD,
        self::DTYPE_INTL_ID => self::SCENARIO_INTL
    ];
    public $data_regions = [];
    public $data_cities = [];
    public $data_warehouses = [];
    public $url_referrer = null;
//    
    public $list_dtypes = [];
    public $list_cities = [];
    public $list_warehouses = [];
//    fields
    public $region_ref;
    public $region_name;
    public $delivery_type;
    public $city_ref;
    public $city_name;
    public $warehouse_ref;
    public $warehouse_name;
    public $delivery_info;
    public $np_recipient_type;
    public $np_recipient_ref;
    public $np_recipient_contact_ref;
    // параметры  для  Юр лиц - берем  из  профиля  клиента
    public $np_recipient_ownership_form;
    public $recipient_organization;
    // end ... Юр лиц
    public $recipient_firstname;
    public $recipient_middlename;
    public $recipient_lastname;
    public $recipient_phone;
    public $order_type;
// отправка Новая Почта

    public $seat = 0;
    public $weight = 0;
    public $volume_general = 0;
//  для отправки на Поштомат Новой Пошти
    public $volumetric_width = 0;
// Длина одного места отправления            
    public $volumetric_length = 0;
// Высота одного места отправления            
    public $volumetric_height = 0;
// Новая почта ref ЕН
    public $np_ref;
//  Тип плательщика
    public $np_payer_type;
// Обратная доставка ( наложенный платеж)
    public $np_backward_delivery_f;
    public $np_backward_delivery_cash;

    //1 	Нова пошта очікує надходження від відправника
//2 	Видалено
//3 	Номер не знайдено
//4 	Відправлення у місті ХХXХ. (Статус для межобластных отправлений)
//NEW - 41 	Відправлення у місті ХХXХ. (Статус для услуг локал стандарт и локал экспресс - доставка в пределах города)
//5 	Відправлення прямує до міста YYYY.
//6 	Відправлення у місті YYYY, орієнтовна доставка до ВІДДІЛЕННЯ-XXX dd-mm.
//Очікуйте додаткове повідомлення про прибуття.
//7, 8 	Прибув на відділення
//9 	Відправлення отримано
//10 	Відправлення отримано %DateReceived%.
//Протягом доби ви одержите SMS-повідомлення про надходження грошового переказу
//та зможете отримати його в касі відділення «Нова пошта».
//11 	Відправлення отримано %DateReceived%.
//Грошовий переказ видано одержувачу.
//14 	Відправлення передано до огляду отримувачу
//101 	На шляху до одержувача
//102, 103, 108 	Відмова одержувача
//104 	Змінено адресу
//105 	Припинено зберігання
//106 	Одержано і створено ЄН зворотньої доставки    


    const NP_TRACKING_AWAITS_FROM_SENDER = 1;
    const NP_TRACKING_REMOVE = 2;
    const NP_TRACKING_NOT_FOUND = 3;
    const NP_TRACKING_IN_CITY_XXXX = 4;
    const NP_TRACKING_IN_CITY_XXXX_LOCAL = 41;
    const NP_TRACKING_DEPARTURE_YYYY = 5;
    const NP_TRACKING_IN_CITY_YYYY = 6;
    const NP_TRACKING_ARRIVED_BRANCH = 7;
    const NP_TRACKING_ARRIVED_BRANCH1 = 8;
    const NP_TRACKING_SENT_RECEIVED = 9;
    const NP_TRACKING_SENT_RECEIVED_DATERECEIVED = 10;
    const NP_TRACKING_SENT_RECEIVED_DATERECEIVED1 = 11;

    public function rules() {
        return [
            // name, email, subject and body are required
            [['recipient_firstname', 'recipient_middlename', 'recipient_lastname', 'recipient_phone'], 'required', 'on' => [self::SCENARIO_NOVAPOSHTA,self::SCENARIO_ANOTHER_METHOD]],
            [[], 'required', 'on' => self::SCENARIO_ANOTHER_METHOD],
            [['delivery_info'], 'required', 'on' => self::SCENARIO_INTL],
            [['city_name', 'warehouse_name'], 'required', 'on' => self::SCENARIO_NOVAPOSHTA],
            [['city_ref', 'city_name', 'warehouse_ref', 'warehouse_name', 'delivery_type', 'url_referrer',
            'np_recipient_type', 'np_recipient_ref', 'np_recipient_contact_ref', 'recipient_organization',
            'recipient_firstname', 'recipient_middlename', 'recipient_lastname', 'recipient_phone',
            'np_payer_type', 'np_backward_delivery_f', 'np_backward_delivery_cash', 'np_recipient_ownership_form', 'delivery_info'
                ], 'safe']
        ];
    }

    public function __construct() {
//        $this->list_dtypes = self::$LIST_DELIVERY_TYPES;

        foreach (self::$LIST_DELIVERY_TYPES as $id => $name) {
            $this->list_dtypes[$id] = \Yii::t('app', $name);
        }
    }

    public function attributeLabels() {
        return [
            'city_name' => 'Город',
            'warehouse' => 'Склад',
            'recipient_firstname' => 'Имя',
            'recipient_middlename' => 'Отчество',
            'recipient_lastname' => 'Фамилия',
            'recipient_phone' => 'Телефон, +38xxxxxxxxxx (Украина)'
        ];
    }

    public function afterValidate() {

        parent::afterValidate();
        if (count($this->errors)) {
            $newErrors = [];
            foreach ($this->errors as $field => $messages) {
                foreach ($messages as $key => $m) {
                    $newErrors[$field][$key] = Yii::t('app', $m);
                }
            }

            $this->clearErrors();
            $this->addErrors($newErrors);
        }
    }

    public function prepareAddress() {
        if ($this->delivery_type == self::DTYPE_NOT_ASSIGNED) {
            $this->delivery_type = self::DTYPE_NOVAPOSHTA_ID;
        }
    }

    protected function getOrderModel() {
        $clsName = null;
        $this->order_type = Yii::$app->request->get('order_type');

        $fields = ['id',
            'delivery_city_ref', 'delivery_city_name', 'delivery_warehouse_ref', 'delivery_warehouse_name',
            'delivery_info', 'delivery_type', 'np_recipient_type',
            'np_recipient_ref', 'np_recipient_contact_ref', 'np_recipient_ownership_form', 'np_recipient_organization',
            'delivery_recipient_firstname', 'delivery_recipient_middlename', 'delivery_recipient_lastname', 'delivery_recipient_phone'
        ];

        switch (Yii::$app->request->get('access_token')) {
            case getenv('DELIVERY_SERVICE_PB_TOKEN_KEY'):
                switch ($this->order_type) {
                    case getenv('ORDER_BOOK'):
                        $clsName = '\app\models\OrderBookPb';

                        break;
                    case getenv('ORDER_PHOTO'):
                    case getenv('ORDER_CANVAS'):
                        $clsName = '\app\models\OrderPrintPb';

                        break;
                }
                break;
            case getenv('DELIVERY_SERVICE_EDS_TOKEN_KEY'):
                switch ($this->order_type) {
                    case getenv('ORDER_BOOK'):
                        $clsName = '\app\models\OrderAlbumEds';

                        break;
                    case getenv('ORDER_PHOTO'):
                        $clsName = '\app\models\OrderPhotoEds';

                        break;
                    case getenv('ORDER_CANVAS'):
                        $clsName = '\app\models\OrderCanvasEds';

                        break;
                    case getenv('ORDER_PRODUCT'):
                        $clsName = '\app\models\OrderProductEds';

                        break;
                    case getenv('ORDER_NS'):
                        $clsName = '\app\models\OrderNonstandardEds';

                        break;
                    case getenv('ORDER_SENDING'):
                        $clsName = '\app\models\OrderSendingEds';
                        $fields[] = 'seat';
                        $fields[] = 'seat_weight';
                        $fields[] = 'seat_length';
                        $fields[] = 'seat_width';
                        $fields[] = 'seat_height';
                        $fields[] = 'np_ref';
                        $fields[] = 'np_payer_type';
                        $fields[] = 'np_backward_delivery_f';
                        $fields[] = 'np_backward_delivery_cash';

                        break;
                    case getenv('ORDER_USER'):
                        $clsName = '\app\models\User';
                        break;
                    case getenv('ORDER_PHOCENTER'):
                        $clsName = '\app\models\PhocenterOrder';
                        $fields[] = 'id_user';
                        break;
                }
                break;
        }

        if (empty($clsName))
            return null;
        else
            return (new $clsName())::find()->select($fields)
                            ->where(['id' => Yii::$app->request->get('order_id')])
                            ->one();
    }

    protected function getParamsFromOrder() {
        $model = $this->getOrderModel();
        if ($model) {
            $this->city_ref = $model->delivery_city_ref;
            $this->city_name = $model->delivery_city_name;
            $this->warehouse_ref = $model->delivery_warehouse_ref;
            $this->warehouse_name = $model->delivery_warehouse_name;

            if ($model->delivery_type <= self::DTYPE_NOT_ASSIGNED) {
                $this->delivery_info = '';
                $this->delivery_type = self::DTYPE_NOVAPOSHTA_ID;
            } else {
                $this->delivery_info = $model->delivery_info;
                $this->delivery_type = $model->delivery_type;
            }

            $this->np_recipient_type = $model->np_recipient_type;
            $this->recipient_firstname = $model->delivery_recipient_firstname;
            $this->recipient_middlename = $model->delivery_recipient_middlename;
            $this->recipient_lastname = $model->delivery_recipient_lastname;
            $this->recipient_phone = $model->delivery_recipient_phone;
            $this->np_recipient_ref = $model->np_recipient_ref;
            $this->np_recipient_contact_ref = $model->np_recipient_contact_ref;

            if ($this->order_type == getenv('ORDER_SENDING')) {
                $this->np_ref = $model->np_ref;
                $this->np_payer_type = $model->np_payer_type;
                $this->np_backward_delivery_f = $model->np_backward_delivery_f;
                $this->np_backward_delivery_cash = $model->np_backward_delivery_cash;

                $this->seat = $model->seat;

                $arr_weight = $model->seat_weight->getValue();
                $arr_length = $model->seat_length->getValue();
                $arr_width = $model->seat_width->getValue();
                $arr_height = $model->seat_height->getValue();

                foreach ($arr_weight as $key => $weight) {
                    $this->weight += floatval($weight);
                    $this->volume_general += floatval($arr_length[$key]) * floatval($arr_width[$key]) * floatval($arr_height[$key]);
                    $this->volumetric_length += floatval($arr_length[$key]);
                    $this->volumetric_width += floatval($arr_width[$key]);
                    $this->volumetric_height += floatval($arr_height[$key]);
                }

                $this->volume_general = $this->volume_general * 10 ** -6;
            }

            return true;
        } else {
            return false;
        }
    }

    public static function getListFormsName() {
        $r = [];
        foreach (self::$LIST_CLASSES as $dtype => $classname) {
            $arr_classname = explode('\\', $classname);
            $r[$dtype] = end($arr_classname);
        }
        return $r;
    }

    public function save($user_id) {
        $r = false;

        $fields = ['id',
            'delivery_city_ref', 'delivery_city_name', 'delivery_warehouse_ref', 'delivery_warehouse_name',
            'delivery_info', 'delivery_type', 'np_recipient_type',
            'np_recipient_ref', 'np_recipient_contact_ref', 'np_recipient_ownership_form', 'np_recipient_organization',
            'delivery_recipient_firstname', 'delivery_recipient_middlename', 'delivery_recipient_lastname',
            'delivery_recipient_phone'
        ];

        $userPb = UserPb::find()->select($fields)
                ->where(['id' => $user_id])
                ->one();

        $userPb->delivery_city_ref = $this->city_ref;
        $userPb->delivery_city_name = htmlentities($this->city_name, ENT_QUOTES, "UTF-8");
        $userPb->delivery_warehouse_ref = $this->warehouse_ref;
        $userPb->delivery_warehouse_name = htmlentities($this->warehouse_name, ENT_QUOTES, "UTF-8");
        $userPb->delivery_info = $this->delivery_info;
        $userPb->delivery_type = $this->delivery_type;
//        $user->np_recipient_type = $this->np_recipient_type;
        $userPb->delivery_recipient_firstname = $this->recipient_firstname;
        $userPb->delivery_recipient_middlename = $this->recipient_middlename;
        $userPb->delivery_recipient_lastname = $this->recipient_lastname;
        $userPb->delivery_recipient_phone = $this->recipient_phone;
        if ($userPb->np_recipient_type != self::NP_RTYPE_ORGANIZATION) {
            $userPb->np_recipient_ref = $this->np_recipient_ref;
        }
        $userPb->np_recipient_contact_ref = $this->np_recipient_contact_ref;
        if ($this->delivery_type == self::DTYPE_NOVAPOSHTA_ID) {

            if ($userPb->np_recipient_type == self::NP_RTYPE_ORGANIZATION) {
                $this->np_recipient_type = self::NP_RTYPE_ORGANIZATION;
                $this->np_recipient_ref = $user->np_recipient_ref;
                $this->np_recipient_contact_ref = $this->organizationGetContactPersons();
                $userPb->np_recipient_contact_ref = $this->np_recipient_contact_ref;
            } else {

                if (empty($this->np_recipient_ref) || $this->np_recipient_ref != Yii::$app->request->get('recipient_np_ref', '')) {
                    list ($this->np_recipient_ref, $this->np_recipient_contact_ref) = $this->saveRecipient();
                    if (empty($this->np_recipient_ref) || empty($this->np_recipient_contact_ref)) {
                        return $r;
                    }
                    $userPb->np_recipient_ref = $this->np_recipient_ref;
                    $userPb->np_recipient_contact_ref = $this->np_recipient_contact_ref;
                }
            }
        }

        if ($userPb->save()) {
            $model = $this->getOrderModel();
            $model->delivery_city_ref = $this->city_ref;
            $model->delivery_city_name = $this->city_name;
            $model->delivery_warehouse_ref = $this->warehouse_ref;
            $model->delivery_warehouse_name = htmlentities($this->warehouse_name, ENT_QUOTES, "UTF-8");
            ;
            $model->delivery_info = $this->delivery_info;
            $model->delivery_type = $this->delivery_type;

            $model->np_recipient_type = $this->np_recipient_type;
            $model->delivery_recipient_firstname = $this->recipient_firstname;
            $model->delivery_recipient_middlename = $this->recipient_middlename;
            $model->delivery_recipient_lastname = $this->recipient_lastname;
            $model->delivery_recipient_phone = $this->recipient_phone;

            $model->np_recipient_ref = $this->np_recipient_ref;
            $model->np_recipient_contact_ref = $this->np_recipient_contact_ref;

            $r = $model->save();

            $userEds = User::find()->select($fields)
                    ->where(['id' => $user_id])
                    ->one();
            $updateUserEds = false;
            foreach ($fields as $f) {
                if ($userPb->{$f} != $userEds->{$f}) {
                    $userEds->{$f} = $userPb->{$f};
                    $updateUserEds = true;
                }
            }

            if ($updateUserEds) {
                $userEds->save();
            }
        }
        return $r;
    }

}

?>