<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Traits\LogsActivity;

class UserController extends Controller
{
    use LogsActivity;
    /**
     * Display a listing of users.
     */
    public function index()
    {
        $users = User::orderByRaw('CASE WHEN role = "clmd_coordinator" THEN 0 ELSE 1 END, created_at DESC')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validationRules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:teacher,school_coordinator,district_coordinator,division_coordinator,clmd_coordinator',
        ];

        // Add role-based location validation (simplified - no region needed)
        $roleLocationRules = [
            'teacher' => ['division_id', 'district_id', 'school_id'],
            'school_coordinator' => ['division_id', 'district_id', 'school_id'],
            'district_coordinator' => ['division_id', 'district_id'],
            'division_coordinator' => ['division_id'],
            'clmd_coordinator' => [] // No location fields needed
        ];

        if (isset($roleLocationRules[$request->role])) {
            $requiredFields = $roleLocationRules[$request->role];
            
            foreach ($requiredFields as $field) {
                if ($field === 'region_id') {
                    $validationRules['region_id'] = 'required|exists:regions,id';
                } elseif ($field === 'division_id') {
                    $validationRules['division_id'] = 'required|exists:divisions,id';
                } elseif ($field === 'district_id') {
                    $validationRules['district_id'] = 'required|exists:districts,id';
                } elseif ($field === 'school_id') {
                    $validationRules['school_id'] = 'required|exists:schools,id';
                }
            }
        }

        $request->validate($validationRules);

        // Additional validation to ensure proper hierarchy
        $this->validateLocationHierarchy($request);

        // Auto-generate userid based on role
        $userid = $this->generateUserid($request->role);

        $userData = [
            'userid' => $userid,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'email_verified_at' => now(),
        ];

        // Add location fields based on role
        $this->addLocationFields($userData, $request);

        $user = User::create($userData);

        // Log user creation activity
        self::logCreate($user, 'user', $user->name);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $validationRules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string|in:teacher,school_coordinator,district_coordinator,division_coordinator,clmd_coordinator',
        ];

        // Add role-based location validation (simplified - no region needed)
        $roleLocationRules = [
            'teacher' => ['division_id', 'district_id', 'school_id'],
            'school_coordinator' => ['division_id', 'district_id', 'school_id'],
            'district_coordinator' => ['division_id', 'district_id'],
            'division_coordinator' => ['division_id'],
            'clmd_coordinator' => [] // No location fields needed
        ];

        if (isset($roleLocationRules[$request->role])) {
            $requiredFields = $roleLocationRules[$request->role];
            
            foreach ($requiredFields as $field) {
                if ($field === 'region_id') {
                    $validationRules['region_id'] = 'required|exists:regions,id';
                } elseif ($field === 'division_id') {
                    $validationRules['division_id'] = 'required|exists:divisions,id';
                } elseif ($field === 'district_id') {
                    $validationRules['district_id'] = 'required|exists:districts,id';
                } elseif ($field === 'school_id') {
                    $validationRules['school_id'] = 'required|exists:schools,id';
                }
            }
        }

        $request->validate($validationRules);

        // Additional validation to ensure proper hierarchy
        $this->validateLocationHierarchy($request);

        // Auto-generate userid based on role
        $userid = $this->generateUserid($request->role);

        $updateData = [
            'userid' => $userid,
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // Add location fields based on role
        $this->addLocationFields($updateData, $request);

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Deactivate the specified user (first step of deletion).
     */
    public function deactivate(User $user)
    {
        // Prevent deactivating self
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'You cannot deactivate your own account.');
        }

        // Log user deactivation activity
        self::logDelete($user, 'user', $user->name . ' (deactivated)');

        $user->deactivate();

        return redirect()->route('users.index')
            ->with('success', 'User account has been deactivated. You can now permanently delete it if needed.');
    }

    /**
     * Reactivate the specified user.
     */
    public function reactivate(User $user)
    {
        // Check if user is actually deactivated
        if (!$user->isDeactivated()) {
            return redirect()->route('users.index')
                ->with('error', 'User is already active.');
        }

        // Log user reactivation activity
        self::logDelete($user, 'user', $user->name . ' (reactivated)');

        $user->reactivate();

        return redirect()->route('users.index')
            ->with('success', 'User account has been reactivated successfully.');
    }

    /**
     * Permanently delete the specified user (second step of deletion).
     */
    public function destroy(User $user)
    {
        // Prevent deleting self
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        // Check if user is deactivated first
        if (!$user->isDeactivated()) {
            return redirect()->route('users.index')
                ->with('error', 'User must be deactivated before permanent deletion.');
        }

        // Log user deletion activity
        self::logDelete($user, 'user', $user->name . ' (permanently deleted)');

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User account has been permanently deleted.');
    }

    /**
     * Show the form for editing the user's profile.
     */
    public function editProfile()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the user's profile.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_picture' => 'boolean',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $file = $request->file('profile_picture');
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('profile-pictures', $filename, 'public');
            $updateData['profile_picture'] = $filePath;
        }

        // Handle profile picture removal
        if ($request->boolean('remove_picture') && $user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
            $updateData['profile_picture'] = null;
        }

        $user->update($updateData);

        return redirect()->route('profile.edit')
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * Validate location hierarchy
     */
    private function validateLocationHierarchy(Request $request)
    {
        // Validate region-division relationship
        if ($request->region_id && $request->division_id) {
            $division = \App\Models\Division::find($request->division_id);
            if (!$division || $division->region_id != $request->region_id) {
                return back()->withErrors(['division_id' => 'Division must belong to the selected region.'])->withInput();
            }
        }

        // Validate division-district relationship
        if ($request->division_id && $request->district_id) {
            $district = \App\Models\District::find($request->district_id);
            if (!$district || $district->division_id != $request->division_id) {
                return back()->withErrors(['district_id' => 'District must belong to the selected division.'])->withInput();
            }
        }

        // Validate district-school relationship
        if ($request->district_id && $request->school_id) {
            $school = \App\Models\School::find($request->school_id);
            if (!$school || $school->district_id != $request->district_id) {
                return back()->withErrors(['school_id' => 'School must belong to the selected district.'])->withInput();
            }
        }
    }

    /**
     * Add location fields to user data based on role
     */
    private function addLocationFields(array &$userData, Request $request)
    {
        $roleLocationRules = [
            'teacher' => ['division_id', 'district_id', 'school_id'],
            'school_coordinator' => ['division_id', 'district_id', 'school_id'],
            'district_coordinator' => ['division_id', 'district_id'],
            'division_coordinator' => ['division_id'],
            'clmd_coordinator' => [] // No location fields needed
        ];

        if (isset($roleLocationRules[$request->role])) {
            $requiredFields = $roleLocationRules[$request->role];
            
            foreach ($requiredFields as $field) {
                if ($request->has($field) && $request->$field) {
                    $userData[$field] = $request->$field;
                }
            }

            // Clear fields that shouldn't be set for this role
            $allLocationFields = ['division_id', 'district_id', 'school_id'];
            foreach ($allLocationFields as $field) {
                if (!in_array($field, $requiredFields)) {
                    $userData[$field] = null;
                }
            }
        } else {
            // Clear all location fields for roles not in the rules
            $userData['division_id'] = null;
            $userData['district_id'] = null;
            $userData['school_id'] = null;
        }
    }

    /**
     * Generate a unique userid based on role
     */
    private function generateUserid($role)
    {
        $prefix = match($role) {
            'clmd_coordinator' => 'CLMDRC',
            'teacher' => 'TCH',
            'school_coordinator' => 'SRC',
            'district_coordinator' => 'DRC',
            'division_coordinator' => 'DIVRC',
            default => 'USR'
        };

        $lastUser = User::where('userid', 'like', $prefix . '%')
            ->orderBy('userid', 'desc')
            ->first();

        if ($lastUser) {
            // Extract the number part after the prefix
            $lastNumber = (int) substr($lastUser->userid, strlen($prefix));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}
