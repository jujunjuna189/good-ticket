<?php

namespace App\Http\Controllers\Form;

use App\Http\Controllers\Controller;
use App\Models\TicketsModel;
use App\Models\TicketsSoldModel;
use Illuminate\Http\Request;

class FormController extends Controller
{
    //
    public function index(Request $request)
    {
        $code_generated = $request->code_generated;


        $tickets = TicketsModel::all();
        $tickets_sold = TicketsSoldModel::all();

        $data['form'] = 'Form';
        $data['tickets'] = $tickets;
        $data['tickets_sold'] = $tickets_sold;

        return view('form.index', $data);
    }

    public function upload(Request $request)
    {
        $data = json_decode($request->item);

        if (count($data) > 0) {
            // Update tickets on sold
            foreach ($data as $val) {
                $obj['status_sold'] = 1;
                TicketsModel::where('code', $val->code)->update($obj);
            }

            // Create Tickets Sold
            foreach ($data as $val) {
                $create = [
                    'code' => $val->code,
                    'name' => $val->name,
                    'gender' => $val->gender,
                ];

                TicketsSoldModel::create($create);
            }
        }

        $response['item_updated'] = $data;
        echo json_encode($response);
    }
}
