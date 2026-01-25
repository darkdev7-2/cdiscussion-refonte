<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'title',
        'slug',
        'description',
        'location',
        'contract_type',
        'salary_range',
        'status',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function getHtmlDescriptionAttribute()
    {
        return \Michelf\Markdown::defaultTransform($this->description);
    }
}
