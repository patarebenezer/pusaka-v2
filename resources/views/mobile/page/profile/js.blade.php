<style>
    .faa-spin {
        width: 2.5rem;
        color: #6079E4;
    }

    .modal {
        top: 0;
        left: 0;
        z-index: 1050;
        display: none;
        width: 100%;
        height: 100%;
        overflow-x: hidden;
        overflow-y: auto;
        outline: 0;
    }

    .modal-dialog {
        position: relative;
        width: auto;
        margin: 0.5rem;
        pointer-events: none;
        overflow: hidden;
        top: 30%;
    }

    .modal-content {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        pointer-events: auto;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, .2);
        border-radius: 12px;
        outline: 0;
    }

    .modal-header {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: space-between;
        padding: 0.5rem 0.5rem;
        border-bottom: 1px solid #dee2e6;
        border-top-left-radius: calc(0.3rem - 1px);
        border-top-right-radius: calc(0.3rem - 1px);
    }

    .modal-body {
        position: relative;
        flex: 1 1 auto;
        padding: 1rem;
    }

    .modal-footer {
        display: flex;
        flex-wrap: wrap;
        flex-shrink: 0;
        align-items: center;
        justify-content: flex-end;
        padding: 0.75rem;
        border-top: 1px solid #dee2e6;
        border-bottom-right-radius: calc(0.3rem - 1px);
        border-bottom-left-radius: calc(0.3rem - 1px);
    }

    .close {
        margin: 0;
        cursor: pointer;
    }

    .myModal {
        position: fixed;
        padding: 1rem;
        height: 100%;
        background: #00000059;
        overflow: hidden;
    }

    .modal-title {
        margin-bottom: 0;
        line-height: 1.5;
        font-size: 1.25rem;
        font-weight: 500;
    }

    @media (min-width: 576px) {
        .modal-dialog {
            max-width: 500px;
            margin: 1.75rem auto;
        }

        .myModal {
            padding: 1.5rem;
            margin-right: 0;
            margin-left: 0;
            border-width: 1px;
            border-top-left-radius: 0.25rem;
            border-top-right-radius: 0.25rem;
        }
    }

    .show.modal,
    .show .modal {
        display: block !important;
    }

    .overflow-hidden {
        overflow: hidden;
    }

    .a-open-file {
        margin-top: 8px;
        display: inline-block;
        border: 1px solid #9f9d9d;
        padding: 5px 10px;
        border-radius: 2px;
    }
</style>

<script>
    function open_modal(selector = null, func = null, modal = null) {
        if (func) {
            func($(selector));
        }

        if (modal) {
            $(modal).addClass('show');
        } else {
            $('#' + $(selector).attr('data-modal')).addClass('show');
        }
    }

    $('.close').on('click', function() {
        let modal = $(this).attr('data-modal');
        $('.select2-dropdown').css('zIndex', '1051')
        $('#' + modal).removeClass('show');
        $('#' + modal + ' form').reset;
        $('#' + modal + ' .a-open-file').remove();
    })

    $('.close-btn').on('click', function() {
        let modal = $(this).attr('data-modal');
        $('.select2-dropdown').css('zIndex', '1051')
        $('#' + modal).removeClass('show');
        $('#' + modal + ' form').reset;
        $('#' + modal + ' .a-open-file').remove();
    })
</script>
