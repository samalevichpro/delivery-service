<?php

namespace app\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class UserPb extends ActiveRecord {

    public static function getDb() {
        // использовать компонент приложения "db2"
        return \Yii::$app->db_pb;
    }

    public static function tableName() {

        return 'userlist';
    }

    public function behaviors() {
        return [
            TimestampBehavior::className(),
        ];
    }

    public function rules() {
        return [
            [['login', 'name', 'surname', 'patronymic',
            'delivery_city_ref', 'delivery_city_name', 'delivery_warehouse_ref', 'delivery_warehouse_name', 'delivery',
'np_recipient_ref', 'np_recipient_contact_ref', 'np_recipient_organization', 'delivery_recipient_firstname', 'delivery_recipient_middlename', 'delivery_recipient_lastname', 'delivery_recipient_phone',
                'np_recipient_ownership_form', 'delivery_info'
                ], 'string'],
            [['id', 'permission', 'delivery_type', 'np_recipient_type'
                ], 'integer'],
        ];
    }

}
