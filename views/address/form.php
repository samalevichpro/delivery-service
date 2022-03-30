<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use yii\jui\AutoComplete;
use yii\web\JsExpression;
use app\models\AddressForm;

$this->title = Yii::t('app', 'Данные для доставки');

if ($address->delivery_type == \app\models\AddressForm::DTYPE_INTL_ID) {
    $displayValue = 'none';
} else {
    $displayValue = 'block';
}

//$this->title = Yii::$app->params['novaposhta_v2_key'];
?>

<div class="fake-modal address-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php
    $form = ActiveForm::begin([
                'id' => 'address-form',
                'layout' => 'horizontal',
                'fieldConfig' => [
                    'template' => "<div class=\"row\">{label}</div><div class=\"row\"><div class=\"col-lg-12\">{input}</div>\n<div class=\"col-lg-12\">{error}</div></div>",
                    'labelOptions' => ['class' => 'col-lg-12 control-label', 'style' => 'text-align: left;'],
                ],
                'enableClientValidation' => false,
    ]);

    echo $form->field($address, 'url_referrer')->hiddenInput()->label(false);
    ?>


    <div class="row">

        <?= Html::activeRadioList($address, 'delivery_type', $address->list_dtypes, ['class' => 'switch-dtypes', 'separator' => '<br>']) ?>


    </div>

    <div class="row">

        <?php
//            if ($address->delivery_type == AddressForm::DTYPE_INTL_ID){
//                echo $this->render('_form_input_intl');
//            } else{
//                echo $this->render('_form_input', ['form' => $form, 'address' => $address]);
//            }
//        
        ?>

        <div id="col-1" class="col-lg-5 col-sm-12 wrap-delivery" style="display:<?= $displayValue ?>;">

            <?php
            echo $form->field($address, 'recipient_lastname')->textInput(['id' => 'recipient-lastname', 'autocomplete' => 'off', 'disabled' => $address->delivery_type == \app\models\AddressForm::DTYPE_INTL_ID])->label(Yii::t('app', $address->getAttributeLabel('recipient_lastname')));
            echo $form->field($address, 'recipient_firstname')->textInput(['id' => 'recipient-firstname', 'autocomplete' => 'off', 'disabled' => $address->delivery_type == \app\models\AddressForm::DTYPE_INTL_ID])->label(Yii::t('app', $address->getAttributeLabel('recipient_firstname')));
            echo $form->field($address, 'recipient_middlename')->textInput(['id' => 'recipient-middlename', 'autocomplete' => 'off', 'disabled' => $address->delivery_type == \app\models\AddressForm::DTYPE_INTL_ID])->label(Yii::t('app', $address->getAttributeLabel('recipient_middlename')));
            echo $form->field($address, 'recipient_phone')->textInput(['id' => 'recipient-phone', 'autocomplete' => 'off', 'disabled' => $address->delivery_type == \app\models\AddressForm::DTYPE_INTL_ID])->label(Yii::t('app', $address->getAttributeLabel('recipient_phone')));
            ?>

        </div>

        <div id="col-2"  class="col-lg-1 col-sm-0"  style="display:<?= $displayValue ?>;">

        </div>

        <div  id="col-3"  class="col-lg-6 col-sm-12">

            <?php
            $template_city_ref = Html::beginTag('div', ['class' => 'row', 'id' => 'row-delivery-city-label', 'style' => 'display:' . $displayValue . ';']);
            $template_city_ref .= '{label}';
            $template_city_ref .= Html::endTag('div');
            $template_city_ref .= Html::beginTag('div', ['class' => 'row', 'id' => 'row-delivery-city-input', 'style' => 'display:' . $displayValue . ';']);
            $template_city_ref .= Html::beginTag('div', ['class' => 'col-lg-12 col-sm-12']);

            $template_city_ref .= AutoComplete::widget([
                        'model' => $address,
                        'attribute' => 'city_name',
                        'options' => ['id' => 'delivery-city', 'class' => 'form-control', 'autocomplete' => 'off', 'disabled' => in_array($address->delivery_type, [\app\models\AddressForm::DTYPE_ANOTHER_METHOD_ID, \app\models\AddressForm::DTYPE_INTL_ID])],
                        'clientOptions' => [
                            'source' => new JsExpression(" function(request, response){
                                    var term = request.term;
                                    var pattern = new RegExp(\"^\" + term, \"i\");

                                    var results = $.map(list_cities, function(elem) {                       
                                        if (pattern.test(elem.label) || pattern.test(elem.label_ru) ) {
                                            return elem;
                                        }
                                    })                    
                                    response(results);                                

                                } 
                                
                                "),
                            'minLength' => '3',
                            'autoFill' => true,
                            'select' => new JsExpression("function( event, ui ) {                                    
                                    let dtype =  $('.switch-dtypes input[type=\"radio\"]:checked').val() ; 
                                    $('#city-ref').val(ui.item.id);
                                    
                                    
                                    if  ( dtype != DTYPE_ANOTHER_METHOD_ID ) {
                                        updateWarehouses(ui.item.id, dtype);
                                    }
			     }")],
            ]);

            $template_city_ref .= '{input}';
            $template_city_ref .= '{error}';
            $template_city_ref .= Html::endTag('div');
            $template_city_ref .= Html::endTag('div');

            echo $form->field($address, 'city_ref', ['template' => $template_city_ref])->hiddenInput(['id' => 'city-ref'])->label(Yii::t('app', 'Город'));

            $template_warehouses_ref = Html::beginTag('div', ['class' => 'row wrap-warehouse', 'id' => 'row-delivery-warehouse-label', 'style' => 'display:' . $displayValue . ';']);
            $template_warehouses_ref .= '{label}';
            $template_warehouses_ref .= Html::endTag('div');
            $template_warehouses_ref .= Html::beginTag('div', ['class' => 'row', 'id' => 'row-delivery-warehouse-input', 'style' => 'display:' . $displayValue . ';']);
            $template_warehouses_ref .= Html::beginTag('div', ['class' => 'col-lg-12 col-sm-12']);
            $template_warehouses_ref .= AutoComplete::widget([
                        'model' => $address,
                        'attribute' => 'warehouse_name',
                        'options' => ['id' => 'delivery-warehouse', 'class' => 'form-control', 'autocomplete' => 'off', 'disabled' => in_array($address->delivery_type, [\app\models\AddressForm::DTYPE_ANOTHER_METHOD_ID, \app\models\AddressForm::DTYPE_INTL_ID])],
                        'clientOptions' => [
//                            'source' => $address->list_warehouses,
                            'source' => new JsExpression(" function(request, response){
                                    var term = request.term;
                                    var pattern = new RegExp(term, \"i\");

                                    var results = $.map(list_warehouses, function(elem) {                       
                                        if (pattern.test(elem.label) || pattern.test(elem.label_ru) ) {
                                            return elem;
                                        }
                                    })                    
                                    response(results);      
                                } 
                                
                                "),
                            'minLength' => '0',
                            'autoFill' => true,
                            'select' => new JsExpression("function( event, ui ) {
                                    $('#warehouse-ref').val(ui.item.id);
			     }")],
            ]);
            $template_warehouses_ref .= '{input}';
            $template_warehouses_ref .= '{error}';
            $template_warehouses_ref .= Html::endTag('div');
            $template_warehouses_ref .= Html::endTag('div');

            echo $form->field($address, 'warehouse_ref', ['template' => $template_warehouses_ref])->hiddenInput(['id' => 'warehouse-ref'])
                    ->label(Yii::t('app', "Номер склада или поштомата"));
            echo $form->field($address, 'delivery_info')->textarea(['rows' => '4', 'style' => 'text-align: left; text-transform: none;'])
                    ->label(Yii::t('app', "Дополнительная информация для доставки этого заказа"));
            ?>   


        </div>

        <div  id="col-country"  class="col-lg-offset-1 col-lg-5 col-sm-12" style = "display: <?= $address->delivery_type == \app\models\AddressForm::DTYPE_INTL_ID ? 'block' : 'none' ?>; " >

            <label><?= Yii::t('app', 'Доставка в страны') ?></label>
            <p><?= Yii::t('app', 'list of countries') ?></p>
        </div>


        <div class="row form-group">
            <div class="col-lg-12 col-sm-12">

                <?php
                echo $form->field($address, 'np_recipient_ref')->hiddenInput(['id' => 'np-recipient-ref'])->label(false);
                echo $form->field($address, 'np_recipient_contact_ref')->hiddenInput(['id' => 'np-recipient-contact-ref'])->label(false);
                ?>

                <?= Html::button(Yii::t('app', 'Сохранить'), ['class' => 'btn btn-primary  pull-right', 'id' => 'btn-save-address']) ?>
                <?= Html::button(Yii::t('app', 'Закрыть'), ['class' => 'btn btn-default pull-right']) ?>

            </div>
        </div>



        <?php ActiveForm::end(); ?>


    </div>
</div>

<?php
//, 'id' => 'btn-back-referrer'

$url_change_dtype = \yii\helpers\Json::htmlEncode(Url::toRoute(['api/change-delivery-type', 'access_token' => Yii::$app->request->get('access_token'), 'user_id' => Yii::$app->user->id]));
$url_change_city = \yii\helpers\Json::htmlEncode(Url::toRoute(['api/change-delivery-city', 'access_token' => Yii::$app->request->get('access_token'), 'user_id' => Yii::$app->user->id]));
//$url_save_address = \yii\helpers\Json::htmlEncode(Url::toRoute(['api/save-address', 'access_token' => Yii::$app->request->get('access_token'), 'user_id' => Yii::$app->user->id]));
$url_referrer = \yii\helpers\Json::htmlEncode($address->url_referrer);
$url_address_form = \yii\helpers\Json::htmlEncode(Yii::$app->request->absoluteUrl);

$list_form_name = app\models\AddressForm::getListFormsName();
$form_name = \yii\helpers\Json::htmlEncode($list_form_name[$address->delivery_type]);
$list_form_name = json_encode($list_form_name);
$list_cities = json_encode($address->list_cities);
$list_warehouses = json_encode($address->list_warehouses);
$dtype_another_method_id = \app\models\AddressForm::DTYPE_ANOTHER_METHOD_ID;
$dtype_intl_id = \app\models\AddressForm::DTYPE_INTL_ID;

//начало многосточной строки, можно использовать любые кавычки
$script = <<< JS
    var url_change_delivery_type =  $url_change_dtype ;
    var url_change_delivery_city =  $url_change_city ;
    var url_address_form = $url_address_form ;     
    var url_referrer = $url_referrer;    
    var list_form_name = $list_form_name ;
    var form_name =  $form_name ;   
    const DTYPE_ANOTHER_METHOD_ID = '$dtype_another_method_id' ;    
    const DTYPE_INTL_ID = '$dtype_intl_id' ;    
    var list_cities = $list_cities;     
    var list_warehouses = $list_warehouses;     
JS;
//маркер конца строки, обязательно сразу, без пробелов и табуляции
$this->registerJs($script, yii\web\View::POS_HEAD, 'global-var');

$this->registerJsFile('/js/address-form.js', ['depends' => ['app\assets\AppAsset']]);
