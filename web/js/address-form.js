/**
 * Comment
 */
function updateWarehouses(city_ref, dtype) {
    showLoader();
    $.ajax({
        url: url_change_delivery_city,
        type: 'post',
        data: {
            city_ref: city_ref,
            dtype: dtype
        },
        success: function (result) {
            let objResult = jQuery.parseJSON(result);
            if (objResult.status) {

                list_warehouses = objResult.warehouses;

//                $('#delivery-warehouse').autocomplete({source: objResult.warehouses});
                $('#delivery-warehouse, #warehouse-ref').val('');

            } else {
                alert('error');
            }
            hideLoader();
        }
    });


}


$(document).ready(function () {

    $('#recipient-lastname, #recipient-firstname, #recipient-middlename, #recipient-phone').on('change', function () {

        $('#np-recipient-ref,#np-recipient-contact-ref').val('');

    });


    $('.switch-dtypes input[type="radio"]').on('click', function () {

        showLoader();

        if ($('#address-form .form-group').hasClass('has-error')) {
            $('#address-form .help-block-error').html('');
            $('#address-form .form-group').removeClass('has-error');

        }


        $('#np-recipient-ref, #np-recipient-contact-ref').val('');


        let dtype = $(this).val();

        $.ajax({
            url: url_change_delivery_type,
            type: 'post',
            data: {
                dtype: dtype
            },
            success: function (result) {
                let objResult = jQuery.parseJSON(result);
                if (objResult.status) {

                    list_cities = objResult.cities;
                    list_warehouses = [];

                    $('#delivery-city, #city-ref,#delivery-warehouse, #warehouse-ref').val('');
                    $('#delivery-city, #delivery-warehouse').prop('disabled', dtype == DTYPE_ANOTHER_METHOD_ID || dtype == DTYPE_INTL_ID);


                    $('#recipient-firstname, #recipient-middlename, #recipient-lastname, #recipient-phone').prop('disabled', dtype == DTYPE_INTL_ID);

                    if ( dtype == DTYPE_INTL_ID ){
                        $('#col-1, #col-2, #row-delivery-city-label, #row-delivery-city-input, #row-delivery-warehouse-label, #row-delivery-warehouse-input').css('display','none');
                        $('#col-country').css('display', 'block');
                    } else {
                        $('#col-1, #col-2, #row-delivery-city-label, #row-delivery-city-input, #row-delivery-warehouse-label, #row-delivery-warehouse-input').css('display','block');
                        $('#col-country').css('display', 'none');
                    }


                    var new_form_name = list_form_name[dtype];
                    $('#address-form').find(':input').each(function () {
                        let name = $(this).prop('name');
                        $(this).prop('name', name.replace(form_name, new_form_name));

                    });

                    form_name = new_form_name;
                } else {
                    alert('error');
                }
                hideLoader();
            }
        });

    });

// сохранить данные для доставки
    $("#btn-save-address").click(function (event) {
        showLoader();
        $('#address-form').submit();
        return false;
    });



    $("#btn-save-address0").click(function (event) {
        showLoader();
//        $('#address-form').submit();
//        return false;

        // Get form
        var form = $('#address-form')[0];
        // Create an FormData object 
        var data = new FormData(form);
        var request = new XMLHttpRequest();
        request.open("POST", url_address_form);
        data.append("dtype", $('.switch-dtypes input[type=\"radio\"]:checked').val());
        // disabled the submit button
        $("#btn-save-address").prop("disabled", true);
        request.send(formData);
        return false;

    });
// закрыть страницу с данными для доставки без сохранения

    $("#address-form .btn-default").click(function (event) {
        showLoader();
        location.href = url_referrer;
        return false;
    });

//
//    $("#btn-save-address1").click(function (event) {
//
//        //stop submit the form, we will post it manually.
//        event.preventDefault();
//
//        // Get form
//        var form = $('#address-form')[0];
//
//        // Create an FormData object 
//        var data = new FormData(form);
//
//        // If you want to add an extra field for the FormData
//        data.append("dtype", $('.switch-dtypes input[type=\"radio\"]:checked').val());
//
//        // disabled the submit button
//        $("#btn-save-address").prop("disabled", true);
//
//// console.log(data);
//
//        $.ajax({
//            type: "POST",
//            enctype: 'multipart/form-data',
//            url: url_save_address,
//            data: data,
//            processData: false,
//            contentType: false,
//            cache: false,
//            timeout: 800000,
//            success: function (data) {
//
////                $("#output").text(data);
//
//                let objResult = jQuery.parseJSON(data);
//                if (objResult.status) {
//                    $("#btn-save-address").prop("disabled", false);
//                } else {
//                    console.log("ERROR : ", objResult);
//                }
//
//
//
//            },
//            error: function (e) {
//
////                $("#output").text(e.responseText);
//                console.log("ERROR : ", e);
//                $("#btn-save-address").prop("disabled", false);
//
//            }
//        });
//
//    });




});