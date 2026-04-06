<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryGenerateModel extends Model
{
    use HasFactory;
    protected $table = 'history_generate';
    protected $fillable = ['code_generated', 'title', 'sub_title'];

    public function tickets()
    {
        return $this->hasMany(TicketsModel::class, 'code_generated', 'code_generated');
    }
}
