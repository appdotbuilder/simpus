<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\BookSource
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Book[] $books
 * @property-read int|null $books_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|BookSource newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BookSource newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BookSource query()
 * @method static \Illuminate\Database\Eloquent\Builder|BookSource whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookSource whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookSource whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookSource whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookSource whereUpdatedAt($value)
 * @method static \Database\Factories\BookSourceFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class BookSource extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get the books for the source.
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'source_id');
    }
}