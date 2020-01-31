<?php

namespace app\models;

//class User extends \yii\base\BaseObject implements \yii\web\IdentityInterface
//{
//    public $id;
//    public $username;
//    public $password;
//    public $authKey;
//    public $accessToken;
//
//    private static $users = [
//        '100' => [
//            'id' => '100',
//            'username' => 'admin',
//            'password' => 'admin',
//            'authKey' => 'test100key',
//            'accessToken' => '100-token',
//        ],
//        '101' => [
//            'id' => '101',
//            'username' => 'demo',
//            'password' => 'demo',
//            'authKey' => 'test101key',
//            'accessToken' => '101-token',
//        ],
//    ];
//

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface {

    public static function getDb() {
        // использовать компонент приложения "db2"
        return \Yii::$app->db_eds;
    }

    public static function tableName() {

        return 'ro_pb.user';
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

    public static function authByAccessToken($token, $user_id) {
        $tokens = self::getTokenList();
        if (isset($tokens[$token])) {
            $tokens[$token];

            $part1_length = strlen($tokens[$token]['HASH']) - $tokens[$token]['KEY_LENGTH'];
            $token_part1 = substr($tokens[$token]['HASH'], 0, $part1_length);
            $password = $tokens[$token]['PASSWORD'];

            if (!empty($part1_length) && !empty($token_part1) && !empty($password) && password_verify($password, $token_part1 . trim($token))) {

                return $tokens[$token];
            } else {
                return null;
            }
        } else {
            return null;
        }
    }

    public static function getTokenList() {
        $keys = ['PB', 'EDS'];

        $vars = ['PASSWORD', 'HASH', 'KEY_LENGTH'];

        $tokens = [];

        foreach ($keys as $key) {
            $values = [];

            foreach ($vars as $v) {
                $values[$v] = getenv('DELIVERY_SERVICE_' . $key . '_TOKEN_' . $v);
            }

            $tokens[getenv('DELIVERY_SERVICE_' . $key . '_TOKEN_KEY')] = $values;
        }

        return $tokens;
    }

    /**
     * @param int|string $id
     *
     * @return null|static
     */
    public static function findIdentity($id) {
        return static::findOne(['id' => $id
//                , 'status' => self::STATUS_ACTIVE 
        ]);
    }

    /**
     * @param mixed $token
     * @param null $type
     * @return null|IdentityInterface|static
     */
    public static function findIdentityByAccessToken($token, $type = null) {
        return static::findOne(['auth_key' => $token]);
    }

    /**
     * @param $email
     *
     * @return null|static
     */
    public static function findByEmail($email) {
        return static::findOne(['email' => $email
//                , 'status' => self::STATUS_ACTIVE 
        ]);
    }

    /**
     * @param $token
     *
     * @return null|static
     */
    public static function findByPasswordResetToken($token) {

        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
                    'password_reset_token' => $token,
//            'status'               => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * @param $token
     *
     * @return bool
     */
    public static function isPasswordResetTokenValid($token) {

        if (empty($token)) {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];

        return $timestamp + $expire >= time();
    }

    /**
     * @return integer|null
     */
    public function getId() {
        return $this->getPrimaryKey();
    }

    /**
     * @return string|null
     */
    public function getAuthKey() {
        return $this->auth_key;
    }

    /**
     * @param string $authKey
     *
     * @return bool
     */
    public function validateAuthKey($authKey) {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * @param $password
     *
     * @return bool
     */
    public function validatePassword($password) {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * @param $password
     * @throws \yii\base\Exception
     */
    public function setPassword($password) {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * @inheritdoc
     */
    public function generateAuthKey() {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * @inheritdoc
     */
    public function generatePasswordResetToken() {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * @inheritdoc
     */
    public function removePasswordResetToken() {
        $this->password_reset_token = null;
    }

}
