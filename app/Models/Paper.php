<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paper extends Model
{
    /** @use HasFactory<\Database\Factories\PaperFactory> */
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'type_id',
        'issue_date',
        'expiry_date',
        'notes',
    ];

    public function casts()
    {
        return [
            'issue_date'  => 'datetime',
            'expiry_date' => 'datetime',
            'created_at'  => 'datetime',
            'updated_at'  => 'datetime',
        ];
    }

    // Relationships
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    // Computed status: expired, expiring_soon, valid, no_expiry
    public function getStatusAttribute()
    {
        if (! $this->expiry_date) {
            return 'no_expiry';
        }

        $today  = Carbon::now()->startOfDay();
        $expiry = Carbon::parse($this->expiry_date)->startOfDay();

        if ($expiry->lt($today)) {
            return 'expired';
        }

        if ($expiry->gte($today) && $expiry->lte($today->copy()->addDays(30))) {
            return 'expiring_soon';
        }

        return 'valid';
    }

}
