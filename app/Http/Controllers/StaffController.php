<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    protected $allowedRoles = ['Admin', 'Manager', 'Receptionist'];

    public function index()
    {
        $staff = Staff::with('role')->get();
        $roles = Role::whereIn('name', $this->allowedRoles)->get();

        $stats = [
            'total' => $staff->count(),
            'active' => $staff->where('status', 'active')->count(),
            'inactive' => $staff->where('status', 'inactive')->count(),
            'total_salary' => $staff->where('status', 'active')->sum('salary'),
        ];

        return view('admin.staff.index', compact('staff', 'roles', 'stats'));
    }

    public function store(Request $request)
    {
        // Get allowed role IDs
        $allowedRoleIds = Role::whereIn('name', $this->allowedRoles)->pluck('id')->toArray();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff',
            'phone' => 'required|string',
            'position' => 'required|string',
            'role_id' => ['required', Rule::in($allowedRoleIds)],
            'salary' => 'required|numeric|min:0',
            'hire_date' => 'required|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string',
        ]);

        // Generate a random password
        $password = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 10);
        $validated['password'] = Hash::make($password);

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('staff_photos'), $filename);
            $validated['photo'] = $filename;
        }

        $staff = Staff::create($validated);

        // Return with the generated password
        return redirect()->route('admin.staff.index')
            ->with('success', "Membre du personnel ajouté avec succès. Email: {$staff->email}, Mot de passe temporaire: {$password}");
    }

    public function update(Request $request, Staff $staff)
    {
        // Get allowed role IDs
        $allowedRoleIds = Role::whereIn('name', $this->allowedRoles)->pluck('id')->toArray();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,' . $staff->id,
            'phone' => 'required|string',
            'position' => 'required|string',
            'role_id' => ['required', Rule::in($allowedRoleIds)],
            'salary' => 'required|numeric|min:0',
            'hire_date' => 'required|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($staff->photo && file_exists(public_path('staff_photos/' . $staff->photo))) {
                unlink(public_path('staff_photos/' . $staff->photo));
            }

            $photo = $request->file('photo');
            $filename = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('staff_photos'), $filename);
            $validated['photo'] = $filename;
        }

        $staff->update($validated);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Informations du personnel mises à jour avec succès.');
    }

    public function destroy(Staff $staff)
    {
        if ($staff->photo && file_exists(public_path('staff_photos/' . $staff->photo))) {
            unlink(public_path('staff_photos/' . $staff->photo));
        }

        $staff->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Membre du personnel supprimé avec succès.');
    }
}
