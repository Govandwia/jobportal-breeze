<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'job_id',
        'cv',
        'status',
    ];

    /**
     * Relasi ke user (pelamar)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke job/vacancy
     * Jika model jobmu bernama 'Job' ganti JobVacancy::class -> Job::class
     */
    public function job()
    {
        return $this->belongsTo(JobVacancy::class, 'job_id');
    }

    /**
     * Accessor untuk URL CV (public storage)
     */
    protected function cvUrl(): Attribute
    {
        return Attribute::get(function () {
            if (empty($this->cv)) {
                return null;
            }
            return asset('storage/' . $this->cv);
        });
    }
}
