<?php
$script = <<< JS
    showLoader();    
    window.top.location.reload();
JS;
//маркер конца строки, обязательно сразу, без пробелов и табуляции
$this->registerJs($script, yii\web\View::POS_READY, 'form-save');
?>