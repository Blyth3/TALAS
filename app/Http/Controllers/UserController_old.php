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
            'userid' => 'nullable|string|max:255|unique:users',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:teacher,school_coordinator,district_coordinator,division_coordinator,clmd_coordinator',
            'office' => 'nullable|string|max:255',
        ];

        // Add location validation for teachers and reading coordinators
        if (in_array($request->role, ['teacher', 'school_coordinator', 'district_coordinator', 'division_coordinator', 'clmd_coordinator'])) {
            
            // Division coordinators and above require division
            if (in_array($request->role, ['teacher', 'school_coordinator', 'district_coordinator', 'division_coordinator'])) {
                $validationRules['division_id'] = 'required|exists:divisions,id,region_id,1';
            }
            
            // District coordinators and above require district
            if (in_array($request->role, ['teacher', 'school_coordinator', 'district_coordinator'])) {
                $validationRules['district_id'] = 'required|exists:districts,id';
            }
            
            // School coordinators and teachers require school
            if (in_array($request->role, ['teacher', 'school_coordinator'])) {
                $validationRules['school_id'] = 'required|exists:schools,id';
            }
        }

        $request->validate($validationRules);

        // Additional validation to ensure Region 1 only
        if ($request->division_id) {
            $division = \App\Models\Division::find($request->division_id);
            if (!$division || $division->region_id != 1) {
                return back()->withErrors(['division_id' => 'Division must belong to Region 1.'])->withInput();
            }
        }

        if ($request->district_id) {
            $district = \App\Models\District::find($request->district_id);
            if (!$district || $district->division->region_id != 1) {
                return back()->withErrors(['district_id' => 'District must belong to Region 1.'])->withInput();
            }
        }

        if ($request->school_id) {
            $school = \App\Models\School::find($request->school_id);
            if (!$school || $school->district->division->region_id != 1) {
                return back()->withErrors(['school_id' => 'School must belong to Region 1.'])->withInput();
            }
        }

        // Generate userid if not provided
        $userid = $request->userid ?: $this->generateUserid($request->role);

        $userData = [
            'userid' => $userid,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'office' => $request->office,
            'email_verified_at' => now(),
        ];

        // Add location fields based on role
        if ($request->role === 'teacher' && $request->school_id) {
            $userData['school_id'] = $request->school_id;
            // Get district and division from school
            $school = \App\Models\School::find($request->school_id);
            if ($school) {
                $userData['district_id'] = $school->district_id;
                $userData['division_id'] = $school->district->division_id;
            }
        } elseif (in_array($request->role, ['school_coordinator', 'district_coordinator', 'division_coordinator', 'clmd_coordinator'])) {
            if ($request->division_id) {
                $userData['division_id'] = $request->division_id;
            }
            if ($request->district_id) {
                $userData['district_id'] = $request->district_id;
            }
        }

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
            'userid' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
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
            'office' => 'nullable|string|max:255',
        ];

        // Add location validation for teachers and reading coordinators
        if (in_array($request->role, ['teacher', 'school_coordinator', 'district_coordinator', 'division_coordinator', 'clmd_coordinator'])) {
            
            // Division coordinators and above require division
            if (in_array($request->role, ['teacher', 'school_coordinator', 'district_coordinator', 'division_coordinator'])) {
                $validationRules['division_id'] = 'required|exists:divisions,id,region_id,1';
            }
            
            // District coordinators and above require district
            if (in_array($request->role, ['teacher', 'school_coordinator', 'district_coordinator'])) {
                $validationRules['district_id'] = 'required|exists:districts,id';
            }
            
            // School coordinators and teachers require school
            if (in_array($request->role, ['teacher', 'school_coordinator'])) {
                $validationRules['school_id'] = 'required|exists:schools,id';
            }
        }

        $request->validate($validationRules);

        // Additional validation to ensure Region 1 only
        if ($request->division_id) {
            $division = \App\Models\Division::find($request->division_id);
            if (!$division || $division->region_id != 1) {
                return back()->withErrors(['division_id' => 'Division must belong to Region 1.'])->withInput();
            }
        }

        if ($request->district_id) {
            $district = \App\Models\District::find($request->district_id);
            if (!$district || $district->division->region_id != 1) {
                return back()->withErrors(['district_id' => 'District must belong to Region 1.'])->withInput();
            }
        }

        if ($request->school_id) {
            $school = \App\Models\School::find($request->school_id);
            if (!$school || $school->district->division->region_id != 1) {
                return back()->withErrors(['school_id' => 'School must belong to Region 1.'])->withInput();
            }
        }

        // Generate userid if not provided
        $userid = $request->userid ?: $this->generateUserid($request->role);

        $updateData = [
            'userid' => $userid,
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'office' => $request->office,
        ];

        // Add location fields based on role
        if (in_array($request->role, ['teacher', 'school_coordinator', 'district_coordinator', 'division_coordinator', 'clmd_coordinator'])) {
            $updateData['division_id'] = $request->division_id;
            $updateData['district_id'] = $request->district_id;
            
            if ($request->role === 'teacher') {
                $updateData['school_id'] = $request->school_id;
            } else {
                // Clear school_id for reading coordinators
                $updateData['school_id'] = null;
            }
        } else {
            // Clear all location fields for other roles
            $updateData['division_id'] = null;
            $updateData['district_id'] = null;
            $updateData['school_id'] = null;
        }

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Prevent CLMD coordinator from deleting themselves
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Show the form for editing the current user's profile.
     */
    public function editProfile()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the current user's profile.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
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
            'office' => 'nullable|string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_picture' => 'nullable|boolean',
        ];

        // Add location validation for teachers and reading coordinators
        if (in_array($user->role, ['teacher', 'school_coordinator', 'district_coordinator', 'division_coordinator', 'clmd_coordinator'])) {
            $validationRules['division_id'] = 'nullable|exists:divisions,id,region_id,1';
            $validationRules['district_id'] = 'nullable|exists:districts,id';
            
            if ($user->role === 'teacher') {
                $validationRules['school_id'] = 'nullable|exists:schools,id';
            }
        }

        $request->validate($validationRules);

        // Only validate current password if user is trying to change password
        if ($request->filled('password')) {
            $request->validate([
                'current_password' => 'required|current_password',
            ]);
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'office' => $request->office,
        ];

        // Add location fields based on role
        if (in_array($user->role, ['teacher', 'school_coordinator', 'district_coordinator', 'division_coordinator', 'clmd_coordinator'])) {
            if ($request->filled('division_id')) {
                $updateData['division_id'] = $request->division_id;
            }
            if ($request->filled('district_id')) {
                $updateData['district_id'] = $request->district_id;
            }
            
            if ($user->role === 'teacher' && $request->filled('school_id')) {
                $updateData['school_id'] = $request->school_id;
            }
        }

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            
            // Store new profile picture
            $file = $request->file('profile_picture');
            $fileName = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('profiles', $fileName, 'public');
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
