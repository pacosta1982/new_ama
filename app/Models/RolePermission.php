<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RolePermission extends Model
{
    protected $fillable = [
        'role_id',
        'page_route',
        'allowed_estados',
        'can_view_all_estados',
    ];

    protected $casts = [
        'allowed_estados' => 'array',
        'can_view_all_estados' => 'boolean',
    ];

    /**
     * Páginas disponibles en el sistema
     */
    public const AVAILABLE_PAGES = [
        'dashboard' => 'Dashboard',
        'applicants.index' => 'Lista de Postulantes',
        'applicants.create' => 'Crear Postulante',
        'applicants.show' => 'Ver Detalle de Postulante',
        'applicants.edit' => 'Editar Postulante',
        'estados.index' => 'Estados',
        'scoring.index' => 'Scoring',
        'users.index' => 'Usuarios',
        'roles.index' => 'Roles',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}
