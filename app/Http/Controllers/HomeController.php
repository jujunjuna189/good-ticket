<?php

namespace App\Http\Controllers;

use App\Models\TicketsModel;
use App\Models\TicketsSoldModel;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $tickets = TicketsModel::orderBy('status_sold', 'desc')->get();
        $tickets_sold = TicketsSoldModel::orderBy('id', 'desc')->get();

        $sold = 0;
        $ready_stok = 0;
        $ttl_price = 0;
        $ttl_price_sold = 0;
        $ttl_price_ready = 0;

        foreach ($tickets as $val) {
            if ($val->status_sold == 1) {
                $sold += 1;
                $ttl_price_sold += $val->price;
            } else {
                $ready_stok += 1;
                $ttl_price_ready += $val->price;
            }

            $ttl_price += $val->price;
        }

        // Gender visitor
        $male = 0;
        $female = 0;

        foreach ($tickets_sold as $val) {
            if ($val->gender == 'Laki-Laki') {
                $male += 1;
            } else {
                $female += 1;
            }
        }

        $data['home'] = 'Dashboard';
        $data['tickets_sold'] = TicketsSoldModel::take(3)->orderBy('id', 'desc')->get();
        $data['tickets'] = $tickets;
        $data['sold'] = $sold;
        $data['ready_stok'] = $ready_stok;
        $data['ttl_price_sold'] = $ttl_price_sold;
        $data['ttl_price_ready'] = $ttl_price_ready;
        $data['ttl_price'] = $ttl_price;
        $data['male'] = $male;
        $data['female'] = $female;

        return view('home', $data);
    }
}
