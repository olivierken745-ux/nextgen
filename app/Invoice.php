<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

class Invoice extends Model
{
    protected $fillable = [
        'order_prefix',
        'prefix',
        'postfix',
        'seal',
        'inv_start',
        'cod_prefix',
        'cod_postfix',
        'terms',
        'sign',
        'user_id',
    ];
}


