<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketsSoldModel extends Model
{
    use HasFactory;
    protected $table = 'tickets_sold';
    protected $fillable = ['code', 'name', 'gender'];

    public function tickets()
    {
        return $this->hasOne(TicketsModel::class, 'code', 'code');
    }
}
