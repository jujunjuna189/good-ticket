@extends('layouts.app_layout')
@section('content')
<div class="az-dashboard-one-title">
    <div>
        <h2 class="az-dashboard-title">{{ $tickets_page }} Barcode</h2>
        <p class="az-dashboard-text">Create barcode with tickets code generate.</p>
    </div>
</div><!-- az-dashboard-one-title -->

<div class="tab-content-custom">
    <div class="row row-sm mg-b-20">
        <div class="col-lg-12 ht-lg-100p mt-3">
            <div class="card card-dashboard-pageviews">
                <div class="card-header">
                    <div>
                        <h6 class="card-title">Tickets Generate</h6>
                        <p class="small">Group By Generate</p>
                    </div>
                </div><!-- card-header -->
                <div class="card-body">
                    <div class="table-responsive mt-4">
                        <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <table class="table table-striped no-footer select-table" id="data_table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Code Generated</th>
                                        <th>Total</th>
                                        <th>Price</th>
                                        <th style="width: 100px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($history_tickets as $val)
                                    <tr>
                                        <td>{{ $no_++ }}</td>
                                        <td>{{ $val->code_generated }}</td>
                                        <td>{{ $val->tickets->count() }}</td>
                                        <td>{{ App\Models\GlobalModel::currency_format( $val->tickets->first()->price) }}</td>
                                        <td style="width: 100px;">
                                            <span class="btn-sm btn-primary cursor-pointer" data-toggle="tooltip" data-placement="top" title="Click to view" onclick="view_list_history('<?= $val->code_generated ?>')"><i class="fa fa-eye"></i></span>
                                            <span class="btn-sm btn-danger cursor-pointer" data-toggle="tooltip" data-placement="top" title="Click to delete" onclick="open_modal_confirm('<?= $val->code_generated ?>')"><i class="fa fa-trash"></i></span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div><!-- table-responsive -->
                </div><!-- card-body -->
            </div><!-- card -->
        </div><!-- col -->
    </div>
</div>
@endsection
@section('modalpage')
<!-- Konfirmation -->
<div class="modal fade" id="modal-good-confirmation" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this data ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-icon-text px-3 py-2" data-dismiss="modal"><i class="ti-close btn-icon-prepend"></i>Close</button>
                <button type="button" class="btn btn-danger btn-icon-text px-3 py-2" id="btn-execute"><i class="ti-trash btn-icon-prepend"></i>Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('pagejs')
<script src="{{ asset('assets/customjs/dataTable.js') }}"></script>
<script>
    const open_modal_confirm = (code_generated) => {
        let parent = '#modal-good-confirmation';
        $(parent).modal('show');

        $('#btn-execute').attr('onclick', 'delete_link(\'' + code_generated + '\')');
    }

    const delete_link = (code_generated) => {
        window.location.href = url + '/tickets/delete?code_generated=' + code_generated;
    }

    const view_list_history = (code_generated) => {
        window.open(url + '/generate/list?code_generated=' + code_generated, '_self');
    }
</script>
@endsection