<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    /** @use HasFactory<\Database\Factories\PolicyFactory> */
    use HasFactory;
      protected $fillable = [
        'user_id',
        'yasminaPolicyID',
        'customerName',
        'customerNationalityID',
        'personalDetails',
        'buildingDetails',
        'address',
        'insuranceProvider',
        'propertyCost',
        'contentsCost',
        'startDate',
        'has_agreed_to_terms_and_conditions',
        'price',
        'status',
        'paymentLink',
        'policyUrl',
        'invoiceUrl',
    ];

    protected $casts = [
        'personalDetails' => 'array',
        'buildingDetails' => 'array',
        'address' => 'array',
        'propertyCost' => 'decimal:2',
        'contentsCost' => 'decimal:2',
        'price' => 'decimal:2',
        'startDate' => 'date',
        'has_agreed_to_terms_and_conditions' => 'boolean',
        'status' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
