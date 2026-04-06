<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketsModel extends Model
{
    use HasFactory;
    protected $table = 'tickets';
    protected $fillable = ['code_generated', 'code', 'price', 'status_sold'];
}
