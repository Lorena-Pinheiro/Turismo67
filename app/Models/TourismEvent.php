<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourismEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id',
        'category_id',
        'reviewed_by',
        'name',
        'description',
        'date',
        'start_time',
        'end_time',
        'venue',
        'address',
        'image',
        'ticket_type',
        'price',
        'status',
        'rejection_reason',
        'featured',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'price' => 'decimal:2',
            'featured' => 'boolean',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
