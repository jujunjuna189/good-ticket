@extends('layouts.app_layout')
@section('content')
<div class="az-dashboard-one-title">
    <div>
        <h2 class="az-dashboard-title">{{ $form }} Page</h2>
        <p class="az-dashboard-text">Scant your code and get data with faster.</p>
    </div>
</div><!-- az-dashboard-one-title -->

<!-- Form -->
<form action="#" method="post" onsubmit="on_search_code(event)">
    <div class="form-group">
        <h6>Barcode</h6>
        <input type="text" name="code_search" id="code_search" placeholder="Code..." required class="form-control" autofocus>
    </div>
</form>
<!-- Content table -->

<div class="row row-sm mg-b-20 mg-lg-b-0">
    <div class="col-lg-5 col-xl-4">
        <div class="card card-dashboard-four">
            <div class="card-header">
                <h6 class="card-title">Ticket Description</h6>
            </div><!-- card-header -->
            <div class="card-body p-1">
                <div class="mb-3">
                    <h2 id="code-ticket">Code</h2>
                </div><!-- col -->
                <div class="border-bottom d-flex justify-content-between pt-2">
                    <p class="small">Code Generated</p>
                    <p><span class="font-weight-bold" id="code_generated-ticket">...</span></p>
                </div>
                <div class="border-bottom d-flex justify-content-between pt-4">
                    <p class="small">Status</p>
                    <p><span class="font-weight-bold" id="status_sold-ticket">...</span></p>
                </div>
                <div class="d-flex justify-content-between pt-4">
                    <p class="small">Price</p>
                    <h3 id="price-ticket"> RP 0</h3>
                </div>
            </div><!-- card-body -->
        </div><!-- card-dashboard-five -->
    </div><!-- col-lg-3 -->
    <div class="col-lg-7 col-xl-8 mg-t-20 mg-lg-t-0">
        <div class="card card-table-one">
            <h6 class="card-title">Found Data</h6>
            <p class="az-content-text mg-b-20">Enter the barcode code and find the data in this section.</p>
            <form action="#" method="post" id="ticket_sold-form" onsubmit="ticket_sold_form_submit(event)">
                <div class="form-group">
                    <h6>Code</h6>
                    <input type="text" name="code_sold" id="code_sold" placeholder="..." required readonly class="form-control">
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <h6>Name</h6>
                            <input type="text" name="name_sold" id="name_sold" placeholder="..." required class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <h6>Gender</h6>
                            <select name="gender_sold" id="gender_sold" class="form-control">
                                <option value="Laki-Laki">Laki-Laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group text-right">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save mr-2"></i> Submit</button>
                </div>
            </form>
        </div><!-- card -->
    </div><!-- col-lg -->

</div><!-- row -->

<div class="row mt-3">
    <div class="col-md-6 col-lg-4 pl-3 pr-2">
        <div class="card card-dashboard-five">
            <div class="card-header">
                <h6 class="card-title">Ticket Data</h6>
                <span class="card-text"></span>
            </div><!-- card-header -->
            <div class="card-body row row-sm">
                <div class="col-6 d-sm-flex align-items-center">
                    <div>
                        <label>Ticket Sold</label>
                        <h4 id="ttl_ticket_sold">0</h4>
                    </div>
                </div><!-- col -->
                <div class="col-6 d-sm-flex align-items-center">
                    <div>
                        <label>Ticket Ready</label>
                        <h4 id="ttl_ticket_ready">0</h4>
                    </div>
                </div><!-- col -->
            </div><!-- card-body -->
        </div><!-- card-dashboard-five -->
    </div><!-- col -->
    <div class="col-md-6 col-lg-8">
        <div class="card card-dashboard-five">
            <div class="card-header">
                <div class="float-left">
                    <h6 class="card-title">Draf Tickets Sold</h6>
                    <span class="card-text">Click the upload button to save the draft data.</span>
                </div>
                <div class="float-right">
                    <span class="btn btn-primary cursor-pointer" id="btn-upload-to-server" onclick="on_upload_server()"><i class="fas fa-arrow-up mr-2"></i> Upload</span>
                </div>
            </div><!-- card-header -->
            <div class="card-body">
                <div class="table-responsive mt-4">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th class="pl-3">#</th>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th class="pr-3">Price</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="list-draf-ticket-sold">
                            <tr>
                                <td colspan="6" class="text-center">Empty</td>
                            </tr>
                        </tbody>
                    </table>
                </div><!-- table-responsive -->
            </div><!-- card-body -->
        </div><!-- card-dashboard-five -->
    </div><!-- col -->
</div>
@endsection
@section('pagejs')
<script>
    let data_tickets = <?= $tickets ?>;
    let data_tickets_sold = <?= $tickets_sold ?>;
    let ticket_draf = {};
    let tickets_list_draf = [];

    $(document).ready(function() {
        // Jika ada draf
        let draf_session = localStorage.getItem('draf_tiket');
        if (draf_session != null) {
            draf_session = JSON.parse(draf_session);
            tickets_list_draf = draf_session;
            set_draf_list_ticket(tickets_list_draf);
        }

        set_section_ticket_sold({
            code: '',
            name: '',
            gender: 'Laki-Laki',
        });

        // Set ttl_ sold
        set_ttl_ticket_data(data_tickets);
    });

    const set_ttl_ticket_data = (array) => {
        let sold = 0;
        let ready = 0;
        let parent_sold = '#ttl_ticket_sold';
        let parent_ready = '#ttl_ticket_ready';

        $.each(array, function(i, row) {
            if (row.status_sold == 1) {
                sold += 1;
            } else {
                ready += 1;
            }

            $(parent_sold).html(sold);
            $(parent_ready).html(ready);
        });
    }

    const on_search_code = (e) => {
        e.preventDefault();
        let search = $('#code_search').val();

        find_ticket(search);
        find_ticket_sold(search);
        $('#code_search').val('');
        $('#code_search').focus();
    }

    const find_ticket = (search = '') => {
        let ticket = data_tickets.find(x => x.code == search);
        ticket_draf = ticket;
        if (ticket == undefined) {
            ticket = {
                code: 'Code not available',
                code_generated: '...',
                price: 0,
                status_sold: -1,
            };

            notif('Code ticket not available', 'warning');
        }

        set_focus_form(ticket_draf);
        set_section_ticket(ticket);
    }

    const set_focus_form = (ticket = undefined) => {
        $('#code_sold').val('');
        set_section_ticket_sold({
            code: '',
            name: '',
            gender: 'Laki-Laki',
        });

        if (ticket == undefined) {
            $('#code_search').focus();
        } else {
            $('#code_sold').val(ticket.code);
            $('#name_sold').focus();
        }
    }

    const set_section_ticket = (ticket = {}) => {
        let code = ticket.code;
        let code_generated = ticket.code_generated;
        let price = ticket.price;
        let status_sold = ticket.status_sold == 0 ? 'Ready' : 'Sold';
        let color = ticket.status_sold == 0 ? 'text-info' : 'text-danger';

        status_sold = ticket.status_sold == -1 ? '...' : status_sold;
        color = ticket.status_sold == -1 ? 'text-dark' : color;

        $('#code-ticket').html(code);
        $('#code_generated-ticket').html(code_generated);
        $('#price-ticket').html(number_format(price));
        $('#status_sold-ticket').html('<span class=' + color + '>' + status_sold + '</span>');
    }

    // Temukan ticket terjual
    const find_ticket_sold = (search = '') => {
        let ticket_sold = data_tickets_sold.find(x => x.code == search);

        if (ticket_sold != undefined) {
            set_section_ticket_sold(ticket_sold);
        }
    }

    const set_section_ticket_sold = (ticket = {}) => {
        let code = ticket.code;
        let name = ticket.name;
        let gender = ticket.gender;

        $('#code_sold').val(code);
        $('#name_sold').val(name);
        $('#gender_sold').val(gender);
    }

    const ticket_sold_form_submit = (e) => {
        e.preventDefault();
        let parent = '#ticket_sold-form';
        let code = $(parent + ' #code_sold').val();
        let name = $(parent + ' #name_sold').val();
        let gender = $(parent + ' #gender_sold').val();
        let price = ticket_draf.price

        if (ticket_draf == undefined || ticket_draf.code == undefined) {
            notif('The form has not been filled', 'warning');
        } else {
            if (ticket_draf.status_sold == 1) {
                notif('Ticket Sold', 'warning');
            } else {
                // Chek apakah sudah di draf
                if (tickets_list_draf.find(x => x.code == code) == undefined) {
                    // Set data to list uploading
                    let data = {
                        'code': code,
                        'name': name,
                        'gender': gender,
                        'price': price,
                    };

                    // Set array draf
                    tickets_list_draf.push(data);
                    set_draf_list_ticket(tickets_list_draf);
                } else {
                    notif('The ticket data has been drafted', 'warning');
                }
            }
        }

        // Focus to form code
        $('#code_search').focus();
    }

    // Set table draf
    const set_draf_list_ticket = (array = []) => {
        let parent = '#list-draf-ticket-sold';
        let view = '';

        var no_ = 1;
        $(parent).html('');
        if (array.length == 0) {
            view = '<tr>' +
                '<td colspan="6" class="text-center">Empty</td>' +
                '</tr>';

            $(parent).html(view);
        } else {
            $.each(array, function(i, row) {
                view = '<tr>' +
                    '<td class="pl-3">' + no_++ + '</td>' +
                    '<td>' + row.code + '</td>' +
                    '<td>' + row.name + '</td>' +
                    '<td>' + row.gender + '</td>' +
                    '<td class="pr-3"><strong class="py-1 rounded text-primary">' + number_format(row.price) + '</strong></td>' +
                    '<td>' +
                    '<a href="#" class="text-danger" onclick="remove_item(\'' + row.code + '\')"><i class="fa fa-trash"></i></a>' +
                    '</td>' +
                    '</tr>';

                $(parent).prepend(view);
            });
        }

        // Save session
        localStorage.setItem('draf_tiket', JSON.stringify(tickets_list_draf));
    }

    const remove_item = (code) => {
        let index_list = tickets_list_draf.findIndex(x => x.code == code);
        tickets_list_draf.splice(index_list, 1);

        set_draf_list_ticket(tickets_list_draf);

        // Focus to form code
        $('#code_search').focus();
    }

    const on_upload_server = () => {

        let data_for_upload = tickets_list_draf;

        // Upload to server / database
        if (data_for_upload.length > 0) {
            $.ajax({
                url: url + '/tickets/upload',
                type: 'post',
                dataType: 'json',
                data: {
                    item: JSON.stringify(data_for_upload),
                },
                headers: {
                    'X-CSRF-TOKEN': token,
                },
                beforeSend: function() {
                    swal_loader('Please wait, uploading data...');
                    $('#btn-upload-to-server').addClass('disabled');
                },
                success: function(data) {
                    close_swal(true, 'Success uploading draf...', 'info');
                    // Update array in load page [data_tickets & data_ticket_sold]
                    update_data_in_page(data.item_updated);
                    $('#btn-upload-to-server').removeClass('disabled');
                },
                error: function(error) {
                    close_swal(true, 'Failed upload data', 'error');
                    console.log(error);
                }
            });
        } else {
            notif('Draf empty', 'warning');
        }
    }

    const update_data_in_page = (array_draf = []) => {
        let date = new Date();
        $.each(array_draf, function(i, row) {
            // Update data_tickets
            var data_ticket_update = data_tickets.findIndex(x => x.code == row.code);
            data_tickets[data_ticket_update]['status_sold'] = 1;
            // Update data_tickets_sold
            if (data_tickets_sold.find(x => x.code == row.code) == undefined) {
                data_tickets_sold.push({
                    id: data_tickets_sold.length > 0 ? (parseInt(data_tickets_sold[(data_tickets_sold.length - 1)]['id']) + 1) : 1,
                    code: row.code,
                    name: row.name,
                    gender: row.gender,
                    created_at: date_format_number_month(date),
                    updated_at: date_format_number_month(date),
                });
            }
        });

        tickets_list_draf = [];
        set_draf_list_ticket([]);
        localStorage.setItem('draf_tiket', null);
        localStorage.clear();

        // Set ttl_ sold
        set_ttl_ticket_data(data_tickets);

        // Focus to input code
        $('#code_search').focus();
    }
</script>
@endsection