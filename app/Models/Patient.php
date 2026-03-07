<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Patient extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'file_number',
        'fullname',
        'date_of_birth',
        'gender',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'nin',
        'photo',
        'blood_group',
        'marital_status',
        'emergency_contact_name',
        'emergency_contact_phone',
        'occupation',
        'facility_id',
        'registered_by',
    ];

    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    // Relationships

    public function encounters()
    {
        return $this->hasMany(Encounter::class);
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    // Accessors

    public function getEnrolleePhotoAttribute()
    {
        $photo = $this->photo;
        if ($photo) {
            if (str_starts_with($photo, 'http')) {
                return $photo;
            }
            // Point to EHR domain storage since photos are stored there
            return 'https://eliyita.haighatech.com/storage/' . ltrim($photo, '/');
        }
        return null;
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    // Scopes

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('file_number', 'LIKE', "%{$term}%")
              ->orWhere('fullname', 'LIKE', "%{$term}%")
              ->orWhere('phone', 'LIKE', "%{$term}%")
              ->orWhere('nin', 'LIKE', "%{$term}%")
              ->orWhere('email', 'LIKE', "%{$term}%");
        });
    }

    public function scopeForFacility($query, $facilityId)
    {
        return $query->where('facility_id', $facilityId);
    }
}
