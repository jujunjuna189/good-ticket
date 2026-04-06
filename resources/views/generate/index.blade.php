@extends('layouts.app_layout')
@section('pagecss')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/customcss/print-render.css') }}" media="print">
@endsection
@section('content')
<div class="az-dashboard-one-title">
    <div>
        <h2 class="az-dashboard-title">{{ $generate }} Barcode</h2>
        <p class="az-dashboard-text">Create barcode with tickets code generate.</p>
    </div>
</div><!-- az-dashboard-one-title -->

<div class="az-dashboard-nav">
    <nav class="nav tab-view-custom">
        <a class="nav-link active" href="#setting_" id="btn-setting_" onclick="on_tab_link('#setting_', '#btn-setting_')"><i class="fa fa-cog"></i> Setting</a>
        <a class="nav-link" href="#generate_" id="btn-generate_" onclick="on_tab_link('#generate_', '#btn-generate_')"><i class="fa fa-print"></i> Barcode</a>
    </nav>

    <nav class="nav">
        <span class="nav-link cursor-pointer" style="display: none;" id="btn-print-barcode" onclick="on_print()"><i class="fa fa-print"></i> Print</span>
        <a class="nav-link" href="#"><i class="fas fa-ellipsis-h"></i></a>
    </nav>
</div>

<div class="tab-content-custom" style="display: none" id="setting_">
    <div class="row row-sm mg-b-20">
        <div class="col-lg-12 ht-lg-100p">
            <div class="card card-dashboard-one">
                <div class="card-header">
                    <div>
                        <h6 class="card-title">Setting Code Generate</h6>
                    </div>
                    <div class="float-right">
                        Created : <span class="font-weight-bold">{{ date('d M Y') }}</span>
                    </div>
                </div><!-- card-header -->
                <div class="card-body py-2 px-4">
                    <form action="#" method="post" id="form-generate-tickets" onsubmit="on_generate(event)">
                        <div class="row row-sm">
                            <div class="col-lg-12">
                                <h6>Ticket Price</h6>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Rp</span>
                                    </div>
                                    <input type="number" name="price" id="price" class="form-control" required placeholder="...">
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <h6>Barcode Type</h6>
                                    <select name="barcode-type" id="barcode-type" class="form-control">
                                        <option value="code128">code128</option>
                                        <option value="code128a">code128a</option>
                                        <option value="code128b">code128b</option>
                                        <option value="code39">code39</option>
                                        <option value="code25">code25</option>
                                        <option value="codabar">codabar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <h6>Mode</h6>
                                    <select name="mode" id="mode" class="form-control">
                                        <option value="1">Random</option>
                                        <option value="2">Sequential Number</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <h6>Total Ticket</h6>
                                    <input type="number" name="ttl_ticket" id="ttl_ticket" class="form-control" required placeholder="...">
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group text-right pt-4">
                                    <button type="submit" class="btn btn-primary"><i class="icon ion-md-barcode mr-2"></i> Generate</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div><!-- card-body -->
            </div><!-- card -->
        </div><!-- col -->
    </div><!-- row -->

    <div class="row row-sm mg-b-20">
        <div class="col-lg-12 ht-lg-100p mt-3">
            <div class="card card-dashboard-pageviews">
                <div class="card-header">
                    <div>
                        <h6 class="card-title">Story Generate</h6>
                        <p>...</p>
                    </div>
                </div><!-- card-header -->
                <div class="card-body" id="history_box">
                    @if($history_generate->count() == 0)
                    <div class="az-list-item" id="empty-box-history">
                        <div>
                            <p class="text-muted small">Empty</p>
                        </div>
                    </div><!-- list-group-item -->
                    <hr class="m-0">
                    @endif
                    @foreach($history_generate as $val)
                    <div class="az-list-item hover-link" data-toggle="tooltip" data-placement="top" title="Click to view" onclick="view_list_history('<?= $val->code_generated ?>')">
                        <div>
                            <h6>{{ $val->title }}</h6>
                            <span>Total of <strong class="text-dark"> {{ $val->tickets->count() }} </strong> barcodes are generated</span>
                        </div>
                        <div>
                            <h6 class="tx-primary">{{ App\Models\GlobalModel::currency_format($val->tickets->first()->price) }}</h6>
                            <span>{{ Carbon\Carbon::make($val->created_at)->format('d M Y') }}</span>
                        </div>
                    </div><!-- list-group-item -->
                    @endforeach
                </div><!-- card-body -->
            </div><!-- card -->
        </div><!-- col -->
    </div>
</div>

<div class="tab-content-custom" style="display: none" id="generate_">
    <div class="row row-sm mg-b-20">
        <div class="col-lg-12 mg-b-20">
            <div class="az-traffic-detail-item">
                <div>
                    <span>Render Barcode</span>
                    <span>
                        <span id="ttl_render">0 </span> <span id="persentase_render">(0%)</span>
                    </span>
                </div>
                <div class="progress">
                    <div class="progress-bar bg-purple" id="progress_bar_render" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                </div><!-- progress -->
            </div>
        </div>
        <div class="col-lg-12 ht-lg-100p">
            <div class="card card-dashboard-one" id="print-box-barcode">
                <div class="card-header">
                    <div>
                        <h6 class="card-title"><i class="fa fa-barcode mr-2"></i> Ticket Code (Barcode)</h6>
                    </div>
                    <div class="float-right">
                        Created : <span class="font-weight-bold">{{ date('d M Y') }}</span>
                    </div>
                </div><!-- card-header -->
                <div class="card-body py-2 pb-4 px-4">
                    <div id="barcode-box" class="w-100 row">
                        <h6 class="text-muted">Setting and generate code, Barcode empty</h6>
                    </div>
                </div><!-- card-body -->
            </div><!-- card -->
        </div><!-- col -->
    </div><!-- row -->
</div>
@endsection
@section('pagejs')
<script>
    let last_generate = <?= isset($history_generate[0]) ? $history_generate[0] : 0 ?>;
    let full_history = <?= $history_generate ?>;
    let data_exist_code = <?= $code ?>;
    let code_array = [];

    $(document).ready(function() {
        let pageURL = $(location).attr("href");
        let check_page = split_text(pageURL);

        if (pageURL.split('#').length > 1) {
            on_tab_link('#' + check_page, '#btn-' + check_page);
        } else {
            on_tab_link('#setting_', '#btn-setting_');
        }

        validate();
    });

    const validate = () => {
        $("#ttl_ticket").keyup(function() {
            var _this = $(this);
            var min = parseInt(_this.attr('min')) || 0; // if min attribute is not defined, 1 is default
            var max = parseInt(_this.attr('max')) || 500; // if max attribute is not defined, 100 is default
            var val = parseInt(_this.val()) || (min - 1); // if input char is not a number the value will be (min - 1) so first condition will be true
            if (val < min) {
                _this.val('');
            }

            if (val > max) {
                var val__ = _this.val().substr(0, (_this.val().length - 1));
                _this.val(val__);
            }
        });
    }

    const split_text = (text) => {
        try {
            text = text.split('#');
            text = text[text.length - 1];

            text = text.split('_');
            text = text[0] + '_';
        } catch (error) {
            text = 'setting_';
        }

        return text;
    }

    const on_tab_link = (tab_view, btn_view) => {
        $('.tab-content-custom').hide();
        $('.tab-view-custom .nav-link').removeClass('active');

        $(tab_view).show();
        $(btn_view).addClass('active');

        if (tab_view == '#generate_') {
            $('#btn-print-barcode').show();
        } else {
            $('#btn-print-barcode').hide();
        }
    }

    const randomCode = (length) => {
        var result = '';
        var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        var charactersLength = characters.length;
        for (var i = 0; i < length; i++) {
            result += characters.charAt(Math.floor(Math.random() *
                charactersLength));
        }
        return result;
    }

    const on_generate = (e) => {
        e.preventDefault();

        let parent = '#form-generate-tickets';

        let mode = $(parent + ' #mode').val();
        let ttl_ticket = parseInt($(parent + ' #ttl_ticket').val());

        swal_loader('Generate Codes...');

        setTimeout(function() {
            let code;

            if (mode == 1) {
                code_ = random_generate(ttl_ticket);
            } else {
                code_ = squential_generate(ttl_ticket);
            }

            // Upload to server
            on_upload_server(code_);
        }, 100);
    }

    const random_generate = (ttl_ = 0) => {
        code_array = [];
        let date = new Date();

        while (true) {
            // Acak Kode
            let random = date.getFullYear().toString() + plus_zero((date.getMonth() + 1)).toString() + plus_zero(date.getDate()).toString() + '-' + randomCode(6);

            // Cek apakah ada kode yang sama di database atau di draf
            if (data_exist_code.findIndex(x => x.code == random) < 0) {
                if (code_array.indexOf(random) < 0) {
                    code_array.push(random);
                }
            }

            // Menghapus data yang sama dengan filter
            var new_array = code_array.filter(function(element, index, self) {
                return index === self.indexOf(element);
            });

            // Mengganti kode draf dengan array filter agar tidak ada kode yang sama
            code_array = new_array;

            // Berhenti mengulangi loop atau perulangan dengan apakah kode sudah mencapai target atau belum jika sudak maka berhenti mengulangi
            if (code_array.length == ttl_) {
                break;
            }
        }

        return code_array;
    }

    const squential_generate = (ttl_ = 0) => {
        code_array = [];
        let date = new Date();
        let count = 1;

        while (true) {
            // Susun Kode
            let squential = date.getFullYear().toString() + plus_zero((date.getMonth() + 1)).toString() + plus_zero(date.getDate()).toString() + '-' + plus_thousand(count++).toString();

            // Cek apakah ada kode yang sama di database atau di draf
            if (data_exist_code.findIndex(x => x.code == squential) < 0) {
                if (code_array.indexOf(squential) < 0) {
                    code_array.push(squential);
                }
            }

            // Menghapus data yang sama dengan filter
            var new_array = code_array.filter(function(element, index, self) {
                return index === self.indexOf(element);
            });

            // Mengganti kode draf dengan array filter agar tidak ada kode yang sama
            code_array = new_array;

            // Berhenti mengulangi loop atau perulangan dengan apakah kode sudah mencapai target atau belum jika sudak maka berhenti mengulangi
            if (code_array.length == ttl_) {
                break;
            }
        }

        return code_array;
    }

    const on_upload_server = (array_code) => {
        let parent = '#form-generate-tickets';
        let last_code = last_code_(last_generate, 'code_generated', '/');
        let barcode_type = $('#barcode-type').val();
        let price = $(parent + ' #price').val();
        let data_upload = [];

        // Create data array
        $.each(array_code, function(i, data) {
            data_upload.push({
                code_generated: barcode_type + '/' + plus_zero(parseInt(last_code) + 1),
                code: data,
                price: price,
                status_sold: 0,
            });
        });

        upload_server(data_upload, array_code);
    }

    const upload_server = (array_set = [], code_ = []) => {
        if (array_set.length > 0) {
            $.ajax({
                url: url + '/generate/add',
                type: 'post',
                dataType: 'json',
                data: {
                    item: JSON.stringify(array_set),
                },
                headers: {
                    'X-CSRF-TOKEN': token,
                },
                beforeSend: function() {
                    swal_loader('Please wait, uploading data...');
                },
                success: function(data) {
                    // Set last code_generator;
                    last_generate = {
                        'code_generated': plus_zero(parseInt(last_code_(data, 'code_generated', '/')))
                    };
                    //Render barcode
                    render_barcode(code_);

                    // Set history data
                    set_history_data(array_set);
                },
                error: function(error) {
                    close_swal(true, 'Failed upload data', 'error');
                    console.log(error);
                }
            });
        } else {
            notif('Item is empty !', 'error');
        }
    }

    const render_barcode = (array_code = []) => {
        let parent = '#barcode-box';
        let progress = 0;

        on_tab_link('#generate_', '#btn-generate_');
        swal_loader('Rendering Barcode...');

        let barcode_type = $('#barcode-type').val();

        $(parent).html('');
        let each = $.each(array_code, function(i, data) {
            let view = '<div class="col-lg-3 col-print-3"><img src="' + url + '/barcode?text=' + data + '&print=false&size=25&codetype=' + barcode_type + '" class="rounded-0 m-3" /></div>';
            $(parent).append(view);
        });

        onImgLoad('img', function() {
            progress++;

            if (progress < array_code.length) {
                $('#btn-print-barcode').hide();
            }

            if (progress == array_code.length) {
                $('#btn-print-barcode').show();
                close_swal(true, 'Success Generate Code & Barcode...', 'info');
            }

            if (progress <= array_code.length) {
                set_progress(progress, array_code.length);
            }
        });
    }

    const set_progress = (value = 0, max = 0) => {
        let persentase = (value / max) * 100;

        $('#ttl_render').html(value);
        $('#persentase_render').html(' (' + Math.round(persentase) + '%)');
        $('#progress_bar_render').attr('style', 'width:' + persentase + '%');
        $('#progress_bar_render').attr('aria-valuenow', persentase);
    }

    const on_print = () => {
        if (code_array.length <= 0) {
            notif('Barcode empty...', 'warning');
        } else {
            window.print();
        }
    }

    const last_code_ = (array, key, split = '') => {
        let last = '';
        try {
            last = array[key].split(split);
            last = last[(last.length - 1)];
        } catch (error) {
            last = 0;
        }

        return last;
    }

    // Set History Data
    const set_history_data = (array_plus = []) => {
        let date = new Date();
        let parent = '#history_box';
        let mont_array = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Aug', 'Sep', 'Okt', 'Nov', 'Des'];
        let new_array_plus = array_plus[0];


        new_array_plus = {
            code_generated: new_array_plus.code_generated,
            title: new_array_plus.code_generated,
            sub_title: '',
            ttl: array_plus.length,
            price: new_array_plus.price,
            created_at: plus_zero(date.getDay()) + ' ' + mont_array[date.getMonth()] + ' ' + date.getFullYear(),
        }

        full_history.unshift(new_array_plus);

        if (full_history.length > 5) {
            $(parent).children().last().remove();
        }

        if ($('#empty-box-history').length != 0) {
            $('#empty-box-history').remove();
        }

        let view = '<div class="az-list-item hover-link" data-toggle="tooltip" data-placement="top" title="Click to view" onclick="view_list_history(\'' + new_array_plus.code_generated + '\')">' +
            '<div>' +
            '<h6>' + new_array_plus.title + '</h6>' +
            '<span>Total of <strong class="text-dark">' + new_array_plus.ttl + '</strong> barcodes are generated</span>' +
            '</div>' +
            '<div>' +
            '<h6 class="tx-primary">' + number_format(new_array_plus.price) + '</h6>' +
            '<span>' + new_array_plus.created_at + '</span>' +
            '</div>' +
            '</div><!-- list-group-item -->';


        $(parent).prepend(view);
        $('[data-toggle="tooltip"]').tooltip();
    }

    const view_list_history = (code_generated) => {
        window.open(url + '/generate/list?code_generated=' + code_generated, '_self');
    }
</script>
@endsection