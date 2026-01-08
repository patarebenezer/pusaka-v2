$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function deleteData(url) {
    if (confirm('Yakin data akan dihapus?')) {
        $.post(url, {
                '_method': 'delete'
            })
            .done(response => {
                showAlert(response.message, 'success');
                table.ajax.reload();
            })
            .fail(errors => {
                showAlert(errors.responseJSON.message, 'danger');
                return;
            });
    }
}

/**
 * Show message like alert
 */
 function showAlert(message, type) {
    let title = '';
    let icon  = '';
    let color  = '';
    switch (type) {
        case 'success':
            title = 'Success';
            icon  = 'fa fa-check-circle-o mr-2';
            color = "green";
            break;
        case 'danger':
            title = 'Failed';
            icon  = 'fa fa-frown-o mr-2';
            color = "red";
            break;
        default:
            break;
    }

    // $('#msg-status').append(`
    //     <div class="alert alert-${type} fixed-top-right">
    //         <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    //         <strong>${title}</strong>
    //         <hr class="message-inner-separator">
    //         <p><i class="${icon} mr-2" aria-hidden="true"></i> ${message}</p>
    //     </div>
    // `);

    Swal.fire({
        title : title,
        html: '<i class="'+icon+'" style="font-size: 100px;color:'+color+'" ></i><br><br>'+message
    });

    setTimeout(() => {
        $('.alert.fixed-top-right').remove();
    }, 3000);
}

$('.select2').select2({
    minimumResultsForSearch: Infinity
});
