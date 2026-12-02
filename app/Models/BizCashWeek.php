<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BizCashWeek extends Model
{
    protected $table = 'biz_cash_weeks';

    protected $fillable = ['week_of', 'in_amount', 'out_amount', 'note'];

    protected $casts = ['week_of' => 'date', 'in_amount' => 'decimal:2', 'out_amount' => 'decimal:2'];
}
