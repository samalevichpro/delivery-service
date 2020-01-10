/**
 * Created by maxbsoft on 12/12/14.
 */
$(function () {


    // $(document).ready(function(){


    var loaderVisible = false;

    var loaderType = 'spinner';

    initLoader = function () {


        if (!loaderVisible)
            ;
        $('.loader').fadeToggle();

        loaderVisible = true;
    };

    showLoader = function (msg) {

        if (!msg) {
            msg = '';
        }
        var opacity = 0.7;
//                var opacity = 0.6;
//            } else {
//                var opacity = 0.8;
//            }

        if ($('.loader').length == 0) {

            $('body').append('<div class="loader" style="display:none; opacity: ' + opacity + ';">'

                    + '<div class="place"><i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><br/><br/>'
                    + '<label></label>'
                    + '</div>'
                    + '</div>'
                    );
            loaderType = 'spinner';
        } else {
            if (loaderType === 'empty') {
                $('.loader .place').html('<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><br/><br/><label></label>');
                $('.loader').css('opacity', opacity);
                loaderType = 'spinner';

            }
        }

        $('.loader label').html(msg);

        if (!loaderVisible)
            ;
        //$('.loader').fadeToggle();

        $('.loader').show();
        loaderVisible = true;
    };

    showLoaderEmpty = function () {

        if ($('.loader').length == 0) {

            $('body').append('<div class="loader" style="display:none; opacity: 0.2;">'
                    + '<div class="place">'

                    + '</div>'
                    + '</div>'
                    );
            loaderType = 'empty';
        } else {
            if (loaderType === 'spinner') {
                // $('.loader .place').html('');
                $('.loader .place').empty();
                $('.loader').css('opacity', '0.2');
                loaderType = 'empty';
            }
        }

        if (!loaderVisible)
            ;
        //$('.loader').fadeToggle();

        $('.loader').show();
        loaderVisible = true;
    };



    updateLoader = function (msg) {

        $('.loader label').html(msg);
    };

    hideLoader = function () {

        loaderVisible = false;
        //$('.loader').fadeToggle();
        $('.loader').hide();
    };

});

//});