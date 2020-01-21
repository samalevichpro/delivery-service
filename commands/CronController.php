<?php

/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace app\commands;

use \Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use app\models\AddressAnothermethodForm;
use app\models\AddressNovaposhtaForm;
use app\models\AddressForm;

/**
 * This command echoes the first argument that you have entered.
 *
 * This command is provided as an example for you to learn how to create console commands.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class CronController extends Controller {

    public function actionNpTracking($id_user = 0 ) {
        $cls = AddressForm::$LIST_CLASSES[AddressForm::DTYPE_NOVAPOSHTA_ID];
        $ds = new $cls(true);
        $ds->getTracking($id_user); 
    }

    /**
     * This command echoes what you have entered as the message.
     * @param string $message the message to be echoed.
     * @return int Exit code
     */
    public function actionAddressGeneral() {


        $data = AddressAnothermethodForm::setCacheCities();
        Yii::$app->cache->set(AddressAnothermethodForm::CACHE_ADDRESS_CITIES, $data, AddressAnothermethodForm::CACHE_ADDRESS_DURATION_MONTH);

        return 'COMPLETE ' . count($data);
    }

    public function actionTest() {

        AddressNovaposhtaForm::setCacheCounterpartyContactPerson();
//        AddressNovaposhtaForm::setCacheCounterparties();
//        Yii::$app->cache->set(AddressAnothermethodForm::CACHE_ADDRESS_CITIES, $data, AddressAnothermethodForm::CACHE_ADDRESS_DURATION_MONTH);
//        return 'COMPLETE '.count($data);
    }

}
