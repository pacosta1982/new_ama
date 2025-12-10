<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\RolePermission;
use App\Models\Estado;
use Illuminate\Http\Request;

class RolePermissionController extends Controller
{
    /**
     * Display a listing of roles with their permissions.
     */
    public function index()
    {
        $roles = Role::with('permissions')->get();

        return view('role-permissions.index', compact('roles'));
    }

    /**
     * Show the form for editing permissions for a role.
     */
    public function edit(Role $role)
    {
        $availablePages = RolePermission::AVAILABLE_PAGES;
        $estados = Estado::where('activo', true)->orderBy('orden')->get();
        $permissions = $role->permissions()->get()->keyBy('page_route');

        return view('role-permissions.edit', compact('role', 'availablePages', 'estados', 'permissions'));
    }

    /**
     * Update the permissions for a role.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => 'required|array',
            'permissions.*.page_route' => 'required|string',
            'permissions.*.enabled' => 'boolean',
            'permissions.*.can_view_all_estados' => 'boolean',
            'permissions.*.allowed_estados' => 'array',
            'permissions.*.allowed_estados.*' => 'integer|exists:estados,id',
        ]);

        // Delete existing permissions for this role
        $role->permissions()->delete();

        // Create new permissions
        foreach ($validated['permissions'] as $permission) {
            // Only create permission if it's enabled
            if ($permission['enabled'] ?? false) {
                RolePermission::create([
                    'role_id' => $role->id,
                    'page_route' => $permission['page_route'],
                    'allowed_estados' => $permission['allowed_estados'] ?? null,
                    'can_view_all_estados' => $permission['can_view_all_estados'] ?? false,
                ]);
            }
        }

        return redirect()
            ->route('role-permissions.index')
            ->with('success', 'Permisos actualizados correctamente.');
    }
}
