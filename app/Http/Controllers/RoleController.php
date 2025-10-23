<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function __construct()
    {
        // Apply 'auth' middleware
        // You'll need to create the 'manage roles' permission
        $this->middleware(['auth']);
    }

    public function index()
    {
        return view('roles.index');
    }

    public function getRoles()
    {
        // Ensure only roles for the 'web' guard are fetched if you have multiple guards
        $roles = Role::where('guard_name', 'web')->orderBy('name')->get();

        return DataTables::of($roles)
            ->addColumn('permissions_count', function ($role) {
                return $role->permissions()->count();
            })
            ->addColumn('actions', function ($role) {
                // Use can() checks if you add specific permissions like 'edit roles', 'delete roles'
                // For simplicity, we'll assume 'manage roles' covers all actions in this section
                return '
                    <a href="javascript:;" class="edit-btn text-secondary me-2" data-id="'.$role->id.'">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="javascript:;" class="delete-btn text-secondary" data-id="'.$role->id.'" data-name="'.htmlspecialchars($role->name).'">
                        <i class="fas fa-trash text-danger"></i>
                    </a>
                    <a href="javascript:;" class="permissions-btn text-secondary ms-2" data-id="'.$role->id.'" data-name="'.htmlspecialchars($role->name).'">
                       <i class="fas fa-key text-warning"></i> Permissions
                    </a>
                ';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function create()
    {
        // This could return a view fragment/modal content via AJAX if needed
        // For simplicity, we'll handle form in the main index view/modal
        // Returning an empty JSON response or a simple structure is fine
        return response()->json(['name' => '', 'permissions' => []]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,NULL,id,guard_name,web|max:255', // Ensure uniqueness for 'web' guard
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);

        return response()->json(['success' => true, 'message' => 'Role created successfully!', 'role' => $role]);
    }

    public function edit(Role $role)
    {
        // Ensure role belongs to 'web' guard
        if ($role->guard_name !== 'web') {
             abort(404);
        }
        return response()->json($role);
    }

    public function update(Request $request, Role $role)
    {
         if ($role->guard_name !== 'web') {
             abort(404);
        }

        $request->validate([
            'name' => 'required|unique:roles,name,'.$role->id.',id,guard_name,web|max:255',
        ]);

        $role->update(['name' => $request->name]);

        return response()->json(['success' => true, 'message' => 'Role updated successfully!']);
    }

    public function destroy(Role $role)
    {
        if ($role->guard_name !== 'web') {
             abort(404);
        }

        $role->delete();

        return response()->json(['success' => true, 'message' => 'Role deleted successfully!']);
    }

    // --- Manage Permissions for a Role ---

    public function showPermissions(Role $role)
    {
        if ($role->guard_name !== 'web') {
             abort(404);
        }

        // Fetch all permissions for the 'web' guard
        $allPermissions = Permission::where('guard_name', 'web')->pluck('name', 'id');
        // Get the permission IDs that the role currently has
        $rolePermissions = $role->permissions()->pluck('id')->toArray(); 

        return response()->json([
            'role' => $role,
            'all_permissions' => $allPermissions,
            'role_permissions' => $rolePermissions
        ]);
    }

    public function updatePermissions(Request $request, Role $role)
    {
        if ($role->guard_name !== 'web') {
            abort(404);
        }

        $validatedData = $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'integer|exists:permissions,id,guard_name,web' 
        ]);

        $permissionIds = $request->input('permissions', []);

        $permissionsToSync = Permission::whereIn('id', $permissionIds)
                                       ->where('guard_name', 'web')
                                       ->get();

        $role->syncPermissions($permissionsToSync);

        return response()->json(['success' => true, 'message' => 'Role permissions updated successfully!']);
    }

    // --- End Manage Permissions ---
}
