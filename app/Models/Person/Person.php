<?php

namespace App\Models\Person;

use App\Enums\PersonType;
use App\Models\User;
use App\Models\Person\Category;
use Database\Factories\Person\PersonFactory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

#[Fillable(['user_id', 'name', 'type'])]
#[UseFactory(PersonFactory::class)]
#[Table('people')]
class Person extends Model
{

    /** @use HasFactory<PersonFactory> */
    use HasFactory, SoftDeletes;

    public const ?int CATEGORY = null;

    public function getForeignKey(): string
    {
        return 'person_id';
    }

    protected static function booted(): void
    {
        $category = static::CATEGORY;

        if ($category === null) {
            return; // Person não filtra nada
        }

        static::addGlobalScope('category', fn (Builder $query) =>
            $query->whereHas('categories', fn (Builder $q) => $q->whereKey($category))
        );

        static::created(fn (Person $person) =>
            $person->categories()->syncWithoutDetaching([$category])
        );
    }

    /**
     * Get the validation rules used to validate people.
     *
     * @return array<string, array<int, ValidationRule|array<mixed>|string>>
     */
    public static function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'integer', Rule::in(array_column(PersonType::cases(), 'value'))],
        ];
    }

    protected function casts(): array
    {
        return [
            'type' => PersonType::class,
        ];
    }

    public function save(array $options = []): bool
    {
        return DB::transaction(fn () => parent::save($options));
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsToMany<Category, $this>
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'people_has_categories')
            ->withTimestamps();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'person_id');
    }

}
