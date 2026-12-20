<?php

namespace App\Models;

use App\Enums\LocationCategory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasUuids;

    protected $fillable = ['name', 'category', 'is_active'];

    protected function casts(): array
    {
        return [
            'category' => LocationCategory::class,
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function isAdministration(): bool
    {
        return $this->category === LocationCategory::ADMINISTRATION;
    }
}
