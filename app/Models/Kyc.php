<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kyc extends Model
{
    use HasFactory;

    // Web Controller ki base par yeh sab fields fillable hone chahiye.
    protected $fillable = [
        'user_id',
        'identity_type', // Web & API
        'full_name',     // Web & API
        'identity_number', // <--- Web Controller se Aaya
        'phone_number',  // Web & API
        'country',       // Web & API
        'city',          // Web & API
        'front_side',    // <--- Web Controller se Aaya (File Path)
        'back_side',     // <--- Web Controller se Aaya (File Path)
        'status',        // Web & API
        
        // Optional/Admin Fields (Pichle steps mein theek kiye gaye)
        'father_name',
        'date_of_birth',
        'address',
        'selfie_with_cnic',
        'submitted_at',
        'admin_notes', 
        'approved_at',
        'rejected_at',
    ];

    public function User()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }
}