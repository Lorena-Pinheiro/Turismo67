<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $organizer_id
 * @property int $category_id
 * @property int|null $reviewed_by
 * @property string $name
 * @property string $description
 * @property Carbon|null $date
 * @property string $start_time
 * @property string $end_time
 * @property string $venue
 * @property string $address
 * @property string|null $image
 * @property string $ticket_type
 * @property string $price
 * @property string $status
 * @property string|null $rejection_reason
 * @property bool $featured
 * @property-read User|null $organizer
 * @property-read Category|null $category
 * @property-read User|null $reviewer
 */
class TourismEvent extends Model
{
    /** @use HasFactory<Factory<TourismEvent>> */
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

    /** @return BelongsTo<User, $this> */
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsTo<User, $this> */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
