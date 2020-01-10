<?php

namespace app\models;

use Yii;
use app\models\AddressForm;
use yii\helpers\ArrayHelper;

/**
 * ContactForm is the model behind the contact form.
 */
class AddressAnothermethodForm extends AddressForm {

    const CACHE_ADDRESS_CITIES = 'address_anothermethod_cities';

    public $np;

    public function __construct() {

        parent::__construct();
        $this->delivery_type = self::DTYPE_ANOTHER_METHOD_ID;
        if (!Yii::$app->request->isPost) {
//            $this->city_ref = Yii::$app->request->get('city_ref');
             $this->getParamsFromOrder();
        }
        $token = Yii::$app->params['novaposhta_v2_key'];
        $this->np = new \LisDev\Delivery\NovaPoshtaApi2(
                Yii::$app->params['novaposhta_v2_key'], Yii::$app->language, // Язык возвращаемых данных: ru (default) | ua | en
                FALSE, // При ошибке в запросе выбрасывать Exception: FALSE (default) | TRUE
                'curl' // Используемый механизм запроса: curl (defalut) | file_get_content
        );
    }

    public function beforeValidate() {

//        $this->np_recipient_type = self::NP_RTYPE_PRIVATEPERSON;
        $this->np_recipient_ref = '';
        $this->np_recipient_contact_ref = '';
        
        return parent::beforeValidate();
//        if (!empty($this->city_name) && !empty($this->city_ref)) {
//            if (isset($this->data_cities[$this->city_ref])) {
//
//                $it = $this->data_cities[$this->city_ref];
//                $name = $it['Description'];
//                if (!empty($it['RegionsDescription'])) {
//                    $name .= ' (' . $it['RegionsDescription'] . ')';
//                }
//
//                $r = trim($this->city_name) == $name;
//            } else {
//
//                $r = false;
//            }
//        } else {
//            $r = false;
//        }
//
//        if ($r) {
//
//            return parent::beforeValidate();
//        } else {
//            $this->addError('city_ref', 'Выберите город из выпадающего списка');
//            return false;
//        }
    }

     
    public function __prepareAddress() {

        $this->data_cities = Yii::$app->cache->get(self::CACHE_ADDRESS_CITIES);
        $this->list_cities = [];
        if (count($this->data_cities)) {
            foreach ($this->data_cities as $ref => $it) {

                $name = $it['Description'];
                $name_ru = $it['DescriptionRu'];

                if (!empty($it['RegionsDescription'])) {
                    $name .= ' (' . $it['RegionsDescription'] . ')';
                    $name_ru .= ' (' . $it['RegionsDescriptionRu'] . ')';
                }
                
                $this->list_cities[] = ['value' => $name, 'label' => $name, 'label_ru' => $name_ru, 'id' => $ref];
                if ($ref == $this->city_ref) {
                    $this->city_name = $name;
                }
            }
        }
    }

    public static function setCacheCities() {

        $token = Yii::$app->params['novaposhta_v2_key'];
        $np = new \LisDev\Delivery\NovaPoshtaApi2(
                Yii::$app->params['novaposhta_v2_key'], Yii::$app->language, // Язык возвращаемых данных: ru (default) | ua | en
                FALSE, // При ошибке в запросе выбрасывать Exception: FALSE (default) | TRUE
                'curl' // Используемый механизм запроса: curl (defalut) | file_get_content
        );
        $data = [];
        $continue = true;
        $page = 0;
        while ($continue) {


            $cities = $np
                    ->model('AddressGeneral')
                    ->method('getSettlements')
                    ->params(["Page" => $page])
                    ->execute();

            if ($cities['success'] && count($cities['data'])) {
                foreach ($cities['data'] as $it) {
                    $data[$it['Ref']] = ['Description' => $it['Description'], 'RegionsDescription' => $it['RegionsDescription'], 'DescriptionRu' => $it['DescriptionRu'], 'RegionsDescriptionRu' => $it['RegionsDescriptionRu'], 'Warehouse' => $it['Warehouse']];
                }
                echo 'Page = ' . $page . ' total cities = ' . count($cities['data']) . PHP_EOL;
                $page++;
            } else {
                $continue = false;
            }
        }

        return $data;
//        if ($cities['success']) {
//            return ArrayHelper::map($cities['data'], 'Ref', 'DescriptionRu');
//        } else {
//            return [];
//        }
    }

}
