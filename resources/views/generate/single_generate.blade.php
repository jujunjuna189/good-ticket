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
        <a href="#" class="nav-link active cursor-pointer"><i class="fa fa-print"></i> Barcode</a>
    </nav>

    <nav class="nav">
        <span class="nav-link cursor-pointer" id="btn-print-barcode" onclick="on_print()"><i class="fa fa-print"></i> Print</span>
        <a class="nav-link" href="#"><i class="fas fa-ellipsis-h"></i></a>
    </nav>
</div>

<div class="tab-content-custom" id="generate_">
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
    let data_code = <?= $code ?>;
    let barcode_type = '<?= $barcode_type ?>';

    $(document).ready(function() {
        render_barcode(data_code);
    });

    const render_barcode = (array_code = []) => {
        let parent = '#barcode-box';
        let progress = 0;

        swal_loader('Rendering Barcode...');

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
        if (data_code.length <= 0) {
            notif('Barcode empty...', 'warning');
        } else {
            window.print();
        }
    }

    const view_list_history = (code_generated) => {
        window.open(url + '/generate/list?code_generated=' + code_generated, '_self');
    }
</script>
@endsection