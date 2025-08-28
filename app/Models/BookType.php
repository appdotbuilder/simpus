<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\BookType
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
 * @method static \Illuminate\Database\Eloquent\Builder|BookType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BookType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BookType query()
 * @method static \Illuminate\Database\Eloquent\Builder|BookType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookType whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BookType whereUpdatedAt($value)
 * @method static \Database\Factories\BookTypeFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class BookType extends Model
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
     * Get the books for the type.
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'type_id');
    }
}