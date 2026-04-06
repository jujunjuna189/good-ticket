// $(document).bind("contextmenu", function (e) {
//     e.preventDefault();
// });

$(document).ready(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

const swal_loader = (message) => {
    $(function () {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-right',
            showConfirmButton: false,
            onOpen: function () {
                swal.showLoading();
            },
        });

        Toast.fire({
            icon: false,
            background: '#fff',
            title: message,
        })
    });
}

const date_format_number_month = (date) => {
    date = date.getFullYear() + '-' + plus_zero((date.getMonth() + 1)) + '-' + plus_zero(date.getDate());
    return date;
}

const close_swal = (notif_status = true, message = 'Success', icon = 'success') => {
    setTimeout(function () {
        Swal.close()

        if (notif_status) {
            notif(message, icon);
        }
    }, 1000)
}

const notif = (message = '', icon = false) => {
    $(function () {
        'use strict';
        resetToastPosition();
        $.toast({
            heading: 'Notifikasi',
            text: message,
            showHideTransition: 'slide',
            position: 'top-right',
            icon: icon,
            stack: false,
            loaderBg: '#57c7d4',
        })
    });
}

const resetToastPosition = () => {
    $('.jq-toast-wrap').removeClass('bottom-left bottom-right top-left top-right mid-center'); // to remove previous position class
    $(".jq-toast-wrap").css({
        "top": "",
        "left": "",
        "bottom": "",
        "right": ""
    }); //to remove previous position style
}

const plus_zero = (value) => {
    value = value < 10 ? '0' + value : value;
    return value;
}

const plus_thousand = (value) => {

    if (value < 10) {
        value = '000' + value;
    } else if (value < 100) {
        value = '00' + value;
    } else if (value < 1000) {
        value = '0' + value;
    } else {
        value = value;
    }

    return value;
}

const number_format = (bilangan = 0, currency = 'Rp') => {
    var reverse = bilangan.toString().split('').reverse().join(''),
        ribuan = reverse.match(/\d{1,3}/g);
    ribuan = ribuan.join('.').split('').reverse().join('');

    var format = currency + ' ' + ribuan;

    return format;
}

/**
     * Trigger a callback when the selected images are loaded:
     * @param {String} selector
     * @param {Function} callback
     */
var onImgLoad = function (selector, callback) {
    $(selector).each(function () {
        if (this.complete || /*for IE 10-*/ $(this).height() > 0) {
            callback.apply(this);
        } else {
            $(this).on('load', function () {
                callback.apply(this);
            });
        }
    });
};

const logout_app = () => {
    let parent_modal = '#modal-good-logout';
    $(parent_modal).modal('show');

    $(parent_modal + ' #btn-logout-execute').attr('onclick', 'btn_logout_yes()');
}

const btn_logout_yes = () => {
    $.ajax({
        url: url + '/logout',
        type: 'post',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': token,
        },
        beforeSend: function () {
            swal_loader('Logout app...');
        },
        success: function (data) {
            location.reload();
        },
        error: function (error) {
            close_swal(true, 'Failed logout app..', 'error');
        }
    });
}