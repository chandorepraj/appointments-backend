<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Appointment extends Model
{
    //
    protected $fillable = ['customer_id', 'service_id', 'start_time', 
    'end_time', 'appointment_date', 'notes', 'status'];

    public function Service(): BelongsTo
    {
        return $this->belongsTo(Service::class);

    }
    public function Customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);

    }
}
