<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get the users that have this role.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Get the permissions for this role.
     */
    public function permissions(): HasMany
    {
        return $this->hasMany(RolePermission::class);
    }

    /**
     * Check if role has access to a specific page route.
     */
    public function hasAccessToPage(string $route): bool
    {
        return $this->permissions()->where('page_route', $route)->exists();
    }

    /**
     * Check if role can view a specific estado.
     */
    public function canViewEstado(int $estadoId): bool
    {
        // Check if any permission allows viewing all estados
        $canViewAll = $this->permissions()
            ->where('can_view_all_estados', true)
            ->exists();

        if ($canViewAll) {
            return true;
        }

        // Check if estado is in allowed_estados for any permission
        $permissions = $this->permissions()
            ->whereNotNull('allowed_estados')
            ->get();

        foreach ($permissions as $permission) {
            if (in_array($estadoId, $permission->allowed_estados ?? [])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get all allowed estado IDs for this role.
     */
    public function getAllowedEstados(): array
    {
        // If role can view all estados, return empty array (means no restriction)
        $canViewAll = $this->permissions()
            ->where('can_view_all_estados', true)
            ->exists();

        if ($canViewAll) {
            return [];
        }

        // Collect all allowed estados from permissions
        $allowedEstados = [];
        $permissions = $this->permissions()
            ->whereNotNull('allowed_estados')
            ->get();

        foreach ($permissions as $permission) {
            $allowedEstados = array_merge($allowedEstados, $permission->allowed_estados ?? []);
        }

        return array_unique($allowedEstados);
    }

    /**
     * Check if role can view all estados.
     */
    public function canViewAllEstados(): bool
    {
        return $this->permissions()
            ->where('can_view_all_estados', true)
            ->exists();
    }
}
