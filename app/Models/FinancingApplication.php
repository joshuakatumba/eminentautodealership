<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancingApplication extends Model
{
    use HasFactory;

    protected $table = 'financing_applications';

    protected $fillable = [
        'customer_id',
        'vehicle_id',
        'loan_amount',
        'down_payment',
        'loan_term_months',
        'interest_rate',
        'monthly_payment',
        'employment_status',
        'employer_name',
        'job_title',
        'monthly_income',
        'credit_score',
        'status',
        'notes',
        'approved_by',
    ];

    protected $casts = [
        'loan_amount' => 'float',
        'down_payment' => 'float',
        'interest_rate' => 'float',
        'monthly_payment' => 'float',
        'monthly_income' => 'float',
        'credit_score' => 'integer',
        'loan_term_months' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
