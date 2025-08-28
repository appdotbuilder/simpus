<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\LibraryClass
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Member[] $members
 * @property-read int|null $members_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|LibraryClass newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LibraryClass newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LibraryClass query()
 * @method static \Illuminate\Database\Eloquent\Builder|LibraryClass whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LibraryClass whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LibraryClass whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LibraryClass whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LibraryClass whereUpdatedAt($value)
 * @method static \Database\Factories\LibraryClassFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class LibraryClass extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'classes';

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
     * Get the members for the class.
     */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'class_id');
    }
}