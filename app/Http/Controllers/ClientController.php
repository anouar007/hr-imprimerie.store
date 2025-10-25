<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Spatie\Permission\Models\Permission; // Add this import

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index()
    {
        return view('clients.index');
    }

    public function getClients()
    {
        return DataTables::of(Client::with('creator')->whereNull('deleted_at'))
            ->addColumn('avatar', function ($client) {
                $img = $client->image 
                    ? asset('storage/' . $client->image) 
                    : 'https://ui-avatars.com/api/?name=' . urlencode($client->name) . '&color=7F9CF5&background=EBF4FF';
                return '<img src="' . $img . '" class="avatar-product rounded-circle me-2">';
            })
            ->addColumn('creator_name', function ($client) {
                return $client->creator ? $client->creator->name : '—';
            })
            ->addColumn('actions', function ($client) {
                return '
                    <a href="javascript:;" class="edit-btn text-secondary me-2" data-id="'.$client->id.'">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="javascript:;" class="delete-btn text-danger" data-id="'.$client->id.'" data-name="'.htmlspecialchars($client->name).'">
                        <i class="fas fa-trash"></i>
                    </a>
                ';
            })
            ->rawColumns(['avatar', 'actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'credit_limit' => 'required|numeric|min:0',
            'membership_date' => 'required|date|before_or_equal:today',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('clients', 'public');
        }

        Client::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'credit_limit' => $request->credit_limit,
            'current_credit' => 0.00, // Starts with no debt
            'total_spent' => 0.00,    // Starts with no spending
            'membership_date' => $request->membership_date,
            'image' => $imagePath,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id()
        ]);

        return response()->json(['success' => true, 'message' => 'Client created successfully!']);
    }

    public function edit(Client $client)
    {
        // Ensure image is a full URL for the frontend
        $client->image = $client->image ? asset('storage/' . $client->image) : null;
        return response()->json($client);
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id . '|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'credit_limit' => 'required|numeric|min:0',
            'membership_date' => 'required|date|before_or_equal:today',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $client->image;
        if ($request->hasFile('image')) {
            // Delete old image
            if ($client->image) {
                Storage::disk('public')->delete($client->image);
            }
            $imagePath = $request->file('image')->store('clients', 'public');
        }

        $client->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'credit_limit' => $request->credit_limit,
            'membership_date' => $request->membership_date,
            'image' => $imagePath,
            'updated_by' => auth()->id()
        ]);

        // Re-fetch the updated client with full image URL
        $updatedClient = Client::find($client->id);
        $updatedClient->image = $updatedClient->image ? asset('storage/' . $updatedClient->image) : null;

        return response()->json(['success' => true, 'message' => 'Client updated successfully!', 'client' => $updatedClient]);
    }

    public function destroy(Client $client)
    {
        // Optional: Check for related records before deleting
        // $relatedCount = $client->sales()->count() + $client->payments()->count();
        // if ($relatedCount > 0) {
        //     return response()->json(['success' => false, 'message' => 'Cannot delete client with related records.'], 400);
        // }

        // Delete associated image file if it exists
        if ($client->image) {
            Storage::disk('public')->delete($client->image);
        }
        $client->delete();
        return response()->json(['success' => true, 'message' => 'Client deleted successfully!']);
    }

    // --- Permissions Management ---

    /**
     * Show all permissions and the ones assigned to the client.
     */
    public function showPermissions(Client $client)
    {
        // Ensure client belongs to 'web' guard (if you use guards)
        // if ($client->guard_name !== 'web') {
        //     abort(404);
        // }

        // Get all permissions for the 'web' guard
        $allPermissions = Permission::where('guard_name', 'web')->pluck('name', 'id'); // id => name

        // Get the permission IDs that the client currently has
        $clientPermissions = $client->permissions()->pluck('id')->toArray(); // Array of permission IDs

        return response()->json([
            'client' => $client,
            'all_permissions' => $allPermissions,
            'client_permissions' => $clientPermissions
        ]);
    }

    /**
     * Update the permissions assigned to the client.
     */
    public function updatePermissions(Request $request, Client $client)
    {
        // Ensure client belongs to 'web' guard (if you use guards)
        // if ($client->guard_name !== 'web') {
        //     abort(404);
        // }

        $request->validate([
            'permissions' => 'array', // Allow empty array (no permissions)
            'permissions.*' => 'integer|exists:permissions,id,guard_name,web' // Validate each permission ID exists and is for 'web' guard
        ]);

        // --- FIX: Convert IDs to Permission Models ---
        // Get the array of permission IDs from the request
        $permissionIds = $request->input('permissions', []); // This will be an array like [1, 2, 3]

        // Fetch the Permission models based on the provided IDs.
        // filter() removes any nulls if an ID was invalid (though validation should prevent this).
        $permissionsToSync = Permission::whereIn('id', $permissionIds)
                                       ->where('guard_name', 'web')
                                       ->get();

        // Use syncPermissions with the collection of models
        $client->syncPermissions($permissionsToSync);

        return response()->json(['success' => true, 'message' => 'Client permissions updated successfully!']);
    }

    // --- End Permissions Management ---
}