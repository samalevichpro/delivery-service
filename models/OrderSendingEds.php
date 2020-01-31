<?php

namespace app\models;

use Yii;
use yii\base\NotSupportedException;
//use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class OrderSendingEds extends ActiveRecord {

    const STATUS_NEW = 0; /// комплектация  посылки
    const STATUS_READY = 1; // укомплектована и упакована
    const STATUS_DONE = 2; // отправлена
    const STATUS_ARCHIVE = 100; // получена

    public static function getDb() {
        return \Yii::$app->db_eds;
    }

    public static function tableName() {

        return 'base.sending';
    }

//
//    public function behaviors() {
//        return [
//            TimestampBehavior::className(),
//        ];
//    }

    public function rules() {
        return [
            [[
            'delivery_city_ref', 'delivery_city_name', 'delivery_warehouse_ref', 'delivery_warehouse_name', 'delivery',
            'np_recipient_ref', 'np_recipient_contact_ref', 'np_recipient_organization', 'delivery_recipient_firstname', 'delivery_recipient_middlename', 'delivery_recipient_lastname', 'delivery_recipient_phone',
                 'np_tracking_status', 'np_scheduled_delivery_date',
                'np_recipient_ownership_form', 'delivery_info'
                ], 'string'],
            [['id', 'delivery_type', 'np_recipient_type' , 'np_tracking_status_code', 'np_backward_delivery_cash', 'np_payer_type'
                ], 'integer'],
            [['np_backward_delivery_f'], 'boolean']
        ];
    }

}
