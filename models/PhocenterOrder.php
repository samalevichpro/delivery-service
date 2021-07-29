<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "phocenter.order".
 *
 * @property int $id
 * @property int $id_user
 * @property int|null $status
 * @property int|null $product_ty
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $photos
 * @property string|null $alphaid
 * @property string|null $vol_no
 * @property int|null $quantity
 * @property int|null $total_ue
 * @property int|null $markup
 * @property string|null $cy
 * @property float|null $rate
 * @property int|null $total
 * @property int|null $id_project
 * @property int|null $delivery_type
 * @property string|null $delivery_city_ref
 * @property string|null $delivery_city_name
 * @property string|null $delivery_warehouse_ref
 * @property string|null $delivery_warehouse_name
 * @property string|null $np_recipient_ref
 * @property string|null $np_recipient_contact_ref
 * @property int|null $np_recipient_type
 * @property string|null $np_recipient_ownership_form
 * @property string|null $np_recipient_organization
 * @property string|null $delivery_recipient_firstname
 * @property string|null $delivery_recipient_middlename
 * @property string|null $delivery_recipient_lastname
 * @property string|null $delivery_recipient_phone
 * @property int|null $np_tracking_status_code
 * @property string|null $np_tracking_status
 * @property bool|null $np_backward_delivery_f
 * @property int|null $np_backward_delivery_cash
 * @property int|null $np_payer_type
 * @property string|null $delivery_info
 * @property string|null $customer_name
 * @property string|null $customer_phone
 * @property string|null $start_checkout_at
 */
class PhocenterOrder extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'phocenter.order';
    }

    /**
     * @return \yii\db\Connection the database connection used by this AR class.
     */
    public static function getDb()
    {
        return Yii::$app->get('db_eds');
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_user'], 'required'],
//            [['id_user', 'status', 'product_ty', 'quantity', 'total_ue', 'markup', 'total', 'id_project', 'delivery_type', 'np_recipient_type', 'np_tracking_status_code', 'np_backward_delivery_cash', 'np_payer_type'], 'default', 'value' => null],
            [['id_user', 'status', 'product_ty', 'quantity', 'total_ue', 'markup', 'total', 'id_project', 'delivery_type', 'np_recipient_type', 'np_tracking_status_code', 'np_backward_delivery_cash', 'np_payer_type'], 'integer'],
            [['created_at', 'updated_at', 'start_checkout_at'], 'safe'],
            [['photos', 'delivery_city_ref', 'delivery_city_name', 'delivery_warehouse_ref', 'delivery_warehouse_name', 'np_tracking_status', 'delivery_info', 'customer_name'], 'string'],
            [['rate'], 'number'],
            [['np_backward_delivery_f'], 'boolean'],
            [['alphaid'], 'string', 'max' => 16],
            [['vol_no'], 'string', 'max' => 8],
            [['cy'], 'string', 'max' => 3],
            [['np_recipient_ref', 'np_recipient_contact_ref', 'np_recipient_ownership_form', 'np_recipient_organization', 'delivery_recipient_firstname', 'delivery_recipient_middlename', 'delivery_recipient_lastname', 'delivery_recipient_phone'], 'string', 'max' => 36],
            [['customer_phone'], 'string', 'max' => 32],
//            [['id_project'], 'exist', 'skipOnError' => true, 'targetClass' => RoPbProject::className(), 'targetAttribute' => ['id_project' => 'id']],
//            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => RoPbUser::className(), 'targetAttribute' => ['id_user' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_user' => 'Id User',
            'status' => 'Status',
            'product_ty' => 'Product Ty',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'photos' => 'Photos',
            'alphaid' => 'Alphaid',
            'vol_no' => 'Vol No',
            'quantity' => 'Quantity',
            'total_ue' => 'Total Ue',
            'markup' => 'Markup',
            'cy' => 'Cy',
            'rate' => 'Rate',
            'total' => 'Total',
            'id_project' => 'Id Project',
            'delivery_type' => 'Delivery Type',
            'delivery_city_ref' => 'Delivery City Ref',
            'delivery_city_name' => 'Delivery City Name',
            'delivery_warehouse_ref' => 'Delivery Warehouse Ref',
            'delivery_warehouse_name' => 'Delivery Warehouse Name',
            'np_recipient_ref' => 'Np Recipient Ref',
            'np_recipient_contact_ref' => 'Np Recipient Contact Ref',
            'np_recipient_type' => 'Np Recipient Type',
            'np_recipient_ownership_form' => 'Np Recipient Ownership Form',
            'np_recipient_organization' => 'Np Recipient Organization',
            'delivery_recipient_firstname' => 'Delivery Recipient Firstname',
            'delivery_recipient_middlename' => 'Delivery Recipient Middlename',
            'delivery_recipient_lastname' => 'Delivery Recipient Lastname',
            'delivery_recipient_phone' => 'Delivery Recipient Phone',
            'np_tracking_status_code' => 'Np Tracking Status Code',
            'np_tracking_status' => 'Np Tracking Status',
            'np_backward_delivery_f' => 'Np Backward Delivery F',
            'np_backward_delivery_cash' => 'Np Backward Delivery Cash',
            'np_payer_type' => 'Np Payer Type',
            'delivery_info' => 'Delivery Info',
            'customer_name' => 'Customer Name',
            'customer_phone' => 'Customer Phone',
            'start_checkout_at' => 'Start Checkout At',
        ];
    }
}
