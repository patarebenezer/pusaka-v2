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
        border-radius: 0.3rem;
        outline: 0;
    }

    .modal-header {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1rem;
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
        display: block;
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

<script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js">
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

<script>
    let data;
    let total_datas = {
        'total_legal': 0,
        'total_pabrik': 0,
        'total_outlet': 0,
        'total_penyelia': 0,
    };

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function start_loading() {
        $.LoadingOverlay("show", {
            image: "",
            fontawesome: "fas fa-circle-notch faa-spin animated"
        });
    }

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

    function my_ajax(url, form, loading) {
        return $.ajax({
            type: "POST",
            url: url,
            dataType: "json",
            data: form,
            processData: false,
            contentType: false,
            beforeSend: function(e) {
                if (loading) {
                    start_loading();
                }
                if (e && e.overrideMimeType) {
                    e.overrideMimeType("application/json;charset=UTF-8");
                }
            },
            success: success_ajax,
        });
    }

    function success_ajax(response) {
        data = {
            'status': true,
            'datas': response.datas
        };
    }

    async function manage_data(url, form, loading = true) {
        let ajax = await my_ajax(url, form, loading);
        return data;
    }

    function stop_loading() {
        $.LoadingOverlay("hide");
    }

    $(document).ajaxStop(function() {
        stop_loading();
    });

    function errorSynchronous(errors) {
        if (errors.responseJSON.errors) {
            if (Object.keys(errors.responseJSON.errors).length > 0) {
                let errs = errors.responseJSON.errors;
                for (const key in errs) {
                    notification_error(errs[key]);
                }
            }
        } else if (errors.responseJSON.message.message) {
            notification_error(errors.responseJSON.message.message);
        }
        $.LoadingOverlay("hide");
    }

    function edit_modal(url, modal, func_simpan, func_other = null, directory_file = 'files') {
        let form = new FormData();
        form.append('url', url);
        $(modal + ' [type="submit"]').prop('disabled', true);
        manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', form).then((response) => {
            let result = response.datas.data;
            for (const key in result) {
                let el = $(`${modal} [name="${key}"]`);
                if (el.length > 0) {
                    if (el.length == 1) {
                        if ($(el)[0].tagName.toLowerCase() == 'input') {
                            if ($(el).attr('type') == 'text' || $(el).attr('type') == 'hidden') {
                                $(el).val(result[key])
                            } else if ($(el).attr('type') == 'number') {
                                $(el).val(parseInt(result[key]))
                            } else if ($(el).attr('type') == 'date') {
                                $(el).val(new Date(result[key]).toISOString().split('T')[0])
                            } else if ($(el).attr('type') == 'file') {
                                let aHtml = $(
                                    `<a href="{{ config('services.halal_url_dev_file.endpoint') }}${directory_file}/${result[key]}" target="_blank" class="a-${key}-${parse_name_modal(modal)} a-open-file" data-fancybox="modal-gallery-0">Show Uploaded</a>`
                                    )
                                $(el).after(aHtml);
                            }
                        } else if ($(el)[0].tagName.toLowerCase() == 'select') {
                            $(el).val(result[key]).select2()
                        } else if ($(el)[0].tagName.toLowerCase() == 'textarea') {
                            $(el).html(result[key])
                        }
                    } else {
                        let type_el = [];
                        for (let i = 0; i < $(el).length; i++) {
                            type_el.push($(el)[i].tagName.toLowerCase());
                        }
                        type_el = Array.from(new Set(type_el.map(item => item)));

                        if (type_el.length > 1) {
                            for (let i = 0; i < $(el).length; i++) {
                                $(el).val(result[key])
                            }
                        }
                    }
                }
            }

            let form = $(`${modal} form`);
            if (form.length > 0) {
                form.attr('class', `form-${parse_name_modal(modal)}`).attr('onsubmit',
                    `${func_simpan}('${modal}')`);
            } else {
                let form = $(
                    `<form class="form-${parse_name_modal(modal)}" onsubmit="${func_simpan}('${modal}')">`);
                $(`${modal}`).children().wrapAll(form);
            }

            if (func_other) {
                func_other(response, modal)
            }

            open_modal(null, null, modal);
            $(modal + ' [type="submit"]').prop('disabled', false)
        }).catch(response => {
            console.log(response)
            notification_error('Gagal mengambil data');
            $(modal + ' [type="submit"]').prop('disabled', false)
        });
    }

    $('.a-back').on('click', (e) => {
        e.preventDefault();
        localStorage.clear();
        console.log(this)
        window.location.href = $(this).attr('href');
    })

    function parse_date(date) {
        return new Date(date).toLocaleDateString();
    }

    function parse_name_modal(modal) {
        let modal_name;
        if (modal.split('#').length > 1) {
            modal_name = modal.split('#')[1];
        } else if (modal.split('.').length > 0) {
            modal_name = modal.split('.')[1];
        } else {
            modal_name = modal;
        }
        return modal_name;
    }

    function parse_data(key, data) {
        let datas = JSON.parse(localStorage.getItem(data));

        for (let i = 0; i < datas.length; i++) {
            if (datas[i].ref_id == key) {
                return datas[i];
            }
        }
    }

    function syncLegal(edit = true, url, table = '.table-legal tbody', hapus = false, method_hapus = null, key_hapus =
        null) {
        let formSync = new FormData();
        formSync.append('url', url);

        let tbody = $(table)
        tbody.empty();

        manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', formSync).then((response) => {
            total_datas['total_legal'] = response.datas.data.total_items;
            response.datas.data.datas.forEach((e, i) => {
                let jenis_dokumen = parse_data(e.jenis_surat, 'jenis_dokumen')
                jenis_dokumen = (jenis_dokumen) ? jenis_dokumen.ref_desc : '';
                jenis_dokumen = (e.jenis_surat == 'LGL07') ? (e.jenis_surat_lainnya + ' (' +
                    jenis_dokumen + ') ') : jenis_dokumen
                tbody.append(`<tr>  
                                <td>${e.id_legal}</td>
                                <td>${jenis_dokumen}</td>
                                <td>${e.no_surat}</td>
                                <td>${parse_date(e.tgl_surat)}</td>
                                <td>${parse_date(e.masa_berlaku)}</td>
                                <td>${e.instansi_penerbit}</td>
                                ${edit ? `<td><button type="button" onclick="edit_modal('pu/aspek_legal/${e.id_legal}', '#modal-edit-legal', 'edit_legal', parse_select_jenis_dokumen('${e.jenis_surat}', '${e.jenis_surat_lainnya}'))">Edit</button></td>` : ''}
                                ${hapus ? `<td><button type="button" onclick="${method_hapus}('${e[key_hapus]}')">Hapus</button></td>` : ''}
                            </tr>`)
            });
            stop_loading();
        }).catch(response => {
            errorSynchronous(response);
        });
    }

    function syncPabrikFasilitas(edit = true, url, table = '.table-pabrik-fasilitas tbody', hapus = false,
        method_hapus = null, key_hapus = null) {
        let formSync = new FormData();
        formSync.append('url', url);

        manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', formSync).then((response) => {
            total_datas['total_pabrik'] = response.datas.data.total_items;
            let tbody = $(table)
            tbody.empty();
            response.datas.data.datas.forEach((e, i) => {
                tbody.append(`<tr>  
                                <td>${e.id_fas}</td>
                                <td>${e.nama}</td>
                                <td>${e.alamat}</td>
                                <td>${e.kab_kota}</td>
                                <td>${e.provinsi}</td>
                                <td>${e.negara}</td>
                                <td>${e.kode_pos}</td>
                                <td>${parse_data(e.status_milik, 'status_milik').ref_desc}</td>
                                <td>
                                    ${edit ? `<button type="button" onclick="edit_modal('pu/pabrik/${e.id_fas}', '#modal-edit-pabrik-fasilitas', 'edit_pabrik_fasilitas', parse_select_pabrik)">Edit</button>` : ''}
                                    ${hapus ? `<button type="button" onclick="${method_hapus}('${e[key_hapus]}')">Hapus</button>` : ''}
                                </td>
                            </tr>`)
            });
            stop_loading();
        }).catch(response => {
            errorSynchronous(response);
        });
    }

    function syncOutlet(edit = true, url, table = '.table-outlet tbody', hapus = false, method_hapus = null, key_hapus =
        null, key_id = 'id_fas') {
        let formSync = new FormData();
        formSync.append('url', url);

        manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', formSync).then((response) => {
            total_datas['total_outlet'] = response.datas.data.total_items;
            let tbody = $(table)
            tbody.empty();
            response.datas.data.datas.forEach((e, i) => {
                tbody.append(`<tr>  
                                <td>${e[key_id]}</td>
                                <td>${e.nama}</td>
                                <td>${e.alamat}</td>
                                <td>${e.kab_kota}</td>
                                <td>${e.provinsi}</td>
                                <td>${e.negara}</td>
                                <td>${e.kode_pos}</td>
                                <td>
                                    ${edit ? `<button type="button" onclick="edit_modal('pu/outlet/${e.id_fas}', '#modal-edit-outlet', 'edit_outlet', parse_select_outlet)">Edit</button>` : ''}
                                    ${hapus ? `<button type="button" onclick="${method_hapus}('${e[key_hapus]}')">Hapus</button>` : ''}
                                </td>
                            </tr>`)
            });
            stop_loading();
        }).catch(response => {
            errorSynchronous(response);
        });
    }

    function syncPenyelia(edit = true, url, table = '.table-penyelia tbody', hapus = false, method_hapus = null,
        key_hapus = null, file_ktp = true, agama = true, nama = true, no_ktp = true, no_sertifikat = true, no_sk = true,
        no_kontak = true) {
        let formSync = new FormData();
        formSync.append('url', url);

        manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', formSync).then((response) => {
            total_datas['total_penyelia'] = response.datas.data.total_items;
            let tbody = $(table)
            tbody.empty();
            response.datas.data.datas.forEach((e, i) => {
                tbody.append(`<tr>  
                                <td>${e.id_penyelia}</td>
                                ${nama ? `<td>${e.nama}</td>` : ''}
                                ${no_ktp ? `<td>${e.no_ktp}</td>` : ''}
                                ${no_sertifikat ? `<td>${e.no_sertifikat}</td>` : ''}
                                <td>${parse_date(e.tgl_sertifikat)}</td>
                                ${no_sk ? `<td>${e.no_sk}</td>` : ''}
                                <td>${parse_date(e.tgl_sk)}</td>
                                ${no_kontak ? `<td>${e.no_kontak}</td>` : ''}
                                ${file_ktp ? `<td><a href="{{ config('services.halal_url_dev_file.endpoint') }}files/${e.file_ktp}" target="_blank" data-fancybox="gallery${i}" class="a-open-file">Show</a></td>` : ''}
                                ${agama ? `<td>${e.agama ?? ''}</td>` : ''}
                                ${edit || hapus ? '<td>' : ''}
                                    ${edit ? `<button type="button" onclick="edit_modal('pu/penyelia/${e.id_penyelia}', '#modal-edit-penyelia', 'edit_penyelia')">Edit</button>` : ''}
                                    ${hapus ? `<button type="button" onclick="${method_hapus}('${e[key_hapus]}')">Hapus</button>` : ''}
                                ${edit || hapus ? '</td>' : ''}
                            </tr>`)
            });
            stop_loading();
        }).catch(response => {
            errorSynchronous(response);
        });
    }
</script>
