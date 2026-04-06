<?php

namespace App\Http\Controllers\Ticket;

use App\Http\Controllers\Controller;
use App\Models\HistoryGenerateModel;
use App\Models\TicketsModel;
use App\Models\TicketsSoldModel;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    //
    public function index()
    {
        $history_generate = HistoryGenerateModel::orderBy('id', 'desc')->get();

        $data['tickets_page'] = 'Tickets';
        $data['history_tickets'] = $history_generate;
        $data['no_'] = 1;

        return view('tickets.index', $data);
    }

    public function delete(Request $request)
    {
        $code_generated = $request->code_generated;

        if ($code_generated != null) {
            HistoryGenerateModel::where('code_generated', $code_generated)->delete();
            TicketsModel::where('code_generated', $code_generated)->delete();
        }

        return redirect()->route('tickets')->with('success', 'Deleted Successfully');
    }

    public function tickets_sold()
    {
        $tickets_sold = TicketsSoldModel::orderBy('id', 'desc')->get();

        $data['tickets_page'] = 'Tickets';
        $data['tickets_sold'] = $tickets_sold;
        $data['no_'] = 1;

        return view('tickets.tickets_sold', $data);
    }

    public function delete_sold(Request $request)
    {
        $code = $request->code;

        if ($code != null) {
            TicketsSoldModel::where('code', $code)->delete();

            $obj['status_sold'] = 0;
            TicketsModel::where('code', $code)->update($obj);
        }

        return redirect()->route('tickets.sold')->with('success', 'Deleted Successfully');
    }
}
