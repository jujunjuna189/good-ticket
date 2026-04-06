@extends('layouts.app_layout')
@section('content')
<div class="az-dashboard-one-title">
    <div>
        <h2 class="az-dashboard-title">{{ $history->title }}</h2>
        <p class="az-dashboard-text">Total of <strong class="text-dark"> {{ $tickets->count() }} </strong> barcodes are generated</p>
    </div>
    <div class="az-content-header-right">
        <div class="media">
            <div class="media-body">
                <label>Created</label>
                <h6>{{ Carbon\Carbon::make($history->created_at)->format('d M Y') }}</h6>
            </div><!-- media-body -->
        </div><!-- media -->
    </div>
</div><!-- az-dashboard-one-title -->

<div class="row row-sm mg-b-20">
    <div class="col-lg-4 mg-t-20 mg-lg-t-0">
        <div class="card card-dashboard-four">
            <div class="card-body pb-4">
                <div class="chart w-100"><canvas id="ticketDonut"></canvas></div>
            </div><!-- card-body -->
        </div><!-- card-dashboard-four -->
    </div><!-- col -->
    <div class="col-lg-8 ht-lg-100p">
        <div class="card card-dashboard-one">
            <div class="card-header">
                <div>
                    <h6 class="card-title">Statistics</h6>
                </div>
            </div><!-- card-header -->
            <div class="card-body px-4">
                <div class="form-group d-flex">
                    <div class="mr-4 d-flex">
                        <div class="bg-info box-small mr-3 rounded"></div> <strong>Sold</strong>
                    </div>
                    <div class="d-flex">
                        <div class="bg-primary box-small mr-3 rounded"></div> <strong>Ready Stok</strong>
                    </div>
                </div>
                <div class="border-bottom d-flex justify-content-between pt-2">
                    <p>Total Price</p>
                    <p><span class="font-weight-bold">{{ App\Models\GlobalModel::currency_format($ttl_price_sold) . ' / ' }}</span> {{ App\Models\GlobalModel::currency_format($ttl_price) }}</p>
                </div>
                <div class="border-bottom d-flex justify-content-between pt-3">
                    <p>Difference</p>
                    <p><span class="font-weight-bold">{{ App\Models\GlobalModel::currency_format($ttl_price_ready) }}</span></p>
                </div>
            </div><!-- card-body -->
        </div><!-- card -->
    </div><!-- col -->
</div><!-- row -->

<div class="row row-sm mg-b-20 mg-lg-b-0">
    <div class="col-lg-12 col-xl-12 mg-t-20 mg-lg-t-0">
        <div class="card card-table-one">
            <div class="card-header bg-white">
                <h6 class="card-title float-left">List Barcode</h6>
                @if($ready_stok != 0)
                <div class="float-right">
                    <span onclick="view_list_history('<?= $history->code_generated ?>')" class="btn-sm btn-primary cursor-pointer" data-toggle="tooltip" data-placement="top" title="Generate {{ $ready_stok }} Tickets or Ready Stok">
                        <i class="icon ion-md-barcode mr-2"></i> Generate
                    </span>
                </div>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive mt-4">
                    <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <table class="table table-striped no-footer select-table" id="data_table">
                            <thead>
                                <tr>
                                    <th class="pl-3">#</th>
                                    <th>Code</th>
                                    <th>Price</th>
                                    <th class="pr-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tickets as $val)
                                <tr>
                                    <td class="pl-3">{{ $no_++ }}</td>
                                    <td>{{ $val->code }}</td>
                                    <td>{{ App\Models\GlobalModel::currency_format( $val->price) }}</td>
                                    <td class="pr-3"><strong class="px-2 py-1 rounded text-primary">{{ $val->status_sold == 1 ? 'Sold' : '...' }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div><!-- table-responsive -->
            </div>
        </div><!-- card -->
    </div><!-- col-lg -->

</div><!-- row -->
@endsection
@section('pagejs')
<script src="{{ asset('assets/customjs/dataTable.js') }}"></script>
<script>
    $(document).ready(function() {
        // Donut Chart
        var datapie = {
            labels: ['Sold', 'Ready Stock'],
            datasets: [{
                data: [<?= $sold ?>, <?= $ready_stok ?>],
                backgroundColor: ['#17a2b8', '#007bff']
            }]
        };

        var optionpie = {
            maintainAspectRatio: false,
            responsive: false,
            legend: {
                display: false,
            },
            animation: {
                animateScale: true,
                animateRotate: true
            }
        };

        // For a doughnut chart
        var ctxpie = document.getElementById('ticketDonut');
        var myPieChart6 = new Chart(ctxpie, {
            type: 'doughnut',
            data: datapie,
            options: optionpie
        });
    });

    const view_list_history = (code_generated) => {
        window.open(url + '/generate/single_generate?code_generated=' + code_generated, '_self');
    }
</script>
@endsection