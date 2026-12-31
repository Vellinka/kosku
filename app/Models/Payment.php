<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['tenant_id', 'month_year', 'amount', 'status', 'paid_at'];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}