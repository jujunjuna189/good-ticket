@extends('layouts.app_layout')
@section('content')
<div class="az-dashboard-one-title">
    <div>
        <h2 class="az-dashboard-title">{{ $home }}</h2>
        <p class="az-dashboard-text">Your web analytics dashboard template.</p>
    </div>
</div><!-- az-dashboard-one-title -->

<div class="row row-sm mg-b-20">
    <div class="col-lg-4">
        <div class="card card-dashboard-two">
            <div class="card-body px-3">
                <div class="pt-3">
                    <h6 class="font-weight-bold">Ticket sales history</h6>
                    <hr>
                </div>
                @if($tickets_sold->count() == 0)
                <div class="az-list-item">
                    <div>
                        <h6 class="text-muted small">History Empty</h6>
                    </div>
                </div><!-- list-group-item -->
                @endif
                @foreach($tickets_sold as $val)
                <div class="az-list-item">
                    <div>
                        <h6>{{ $val->name }}</h6>
                        <span>{{ $val->code }}</span>
                    </div>
                    <div>
                        <h6 class="tx-primary">{{ App\Models\GlobalModel::currency_format($val->tickets->price) }}</h6>
                        <span>{{ Carbon\Carbon::make($val->created_at)->format('d M Y') }}</span>
                    </div>
                </div><!-- list-group-item -->
                @endforeach
            </div><!-- card-body -->
        </div><!-- card -->

    </div><!-- col -->
    <div class="col-lg-8 mg-t-20 mg-lg-t-0">
        <div class="card card-dashboard-four">
            <div class="card-header">
                <h6 class="card-title">Ticket sales chart</h6>
            </div><!-- card-header -->
            <div class="card-body row pb-4">
                <div class="col-md-6 d-flex align-items-center">
                    <div class="chart"><canvas id="ticketDonutHome"></canvas></div>
                </div><!-- col -->
                <div class="col-md-6 col-lg-6 mg-lg-l-auto mg-t-20 mg-md-t-0">
                    <div class="form-group d-flex">
                        <div class="mr-4 d-flex">
                            <div class="bg-info box-small mr-3 rounded"></div> <strong>Sold</strong>
                        </div>
                        <div class="d-flex">
                            <div class="bg-primary box-small mr-3 rounded"></div> <strong>Ready Stok</strong>
                        </div>
                    </div>
                    <div class="mt-2 d-flex">
                        <div class="mr-5">
                            <label class="mg-b-0">Sold</label>
                            <h2>{{ $sold }}</h2>
                        </div>
                        <div>
                            <label class="mg-b-0">Ready</label>
                            <h2>{{ $ready_stok }}</h2>
                        </div>
                    </div>
                </div><!-- col -->
            </div><!-- card-body -->
        </div><!-- card-dashboard-four -->
    </div><!-- col -->
</div><!-- row -->
<div class="row">
    <div class="col-lg-12 mg-t-20 mg-lg-t-0">
        <div class="card card-dashboard-four">
            <div class="card-header">
                <h6 class="card-title">Average visitor</h6>
            </div><!-- card-header -->
            <div class="card-body row pb-4">
                <div class="col-md-6 d-flex align-items-center">
                    <div class="chart"><canvas id="genderDonutHome"></canvas></div>
                </div><!-- col -->
                <div class="col-md-6 col-lg-6 mg-lg-l-auto mg-t-20 mg-md-t-0">
                    <div class="form-group d-flex">
                        <div class="mr-4 d-flex">
                            <div class="bg-info box-small mr-3 rounded"></div> <strong>Male</strong>
                        </div>
                        <div class="d-flex">
                            <div class="bg-primary box-small mr-3 rounded"></div> <strong>Female</strong>
                        </div>
                    </div>
                    <div class="mt-2 d-flex">
                        <div class="mr-5">
                            <label class="mg-b-0">Male</label>
                            <h2>{{ $male }}</h2>
                        </div>
                        <div>
                            <label class="mg-b-0">Female</label>
                            <h2>{{ $female }}</h2>
                        </div>
                    </div>
                </div><!-- col -->
            </div><!-- card-body -->
        </div><!-- card-dashboard-four -->
    </div><!-- col -->
</div>
@endsection
@section('pagejs')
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
        var ctxpie = document.getElementById('ticketDonutHome');
        var myPieChart6 = new Chart(ctxpie, {
            type: 'doughnut',
            data: datapie,
            options: optionpie
        });

        var datagender = {
            labels: ['Male', 'Female'],
            datasets: [{
                data: [<?= $male ?>, <?= $female ?>],
                backgroundColor: ['#17a2b8', '#007bff']
            }]
        };

        // For a doughnut chart
        var ctxpie = document.getElementById('genderDonutHome');
        var myPieChart6 = new Chart(ctxpie, {
            type: 'doughnut',
            data: datagender,
            options: optionpie
        });
    });
</script>
@endsection