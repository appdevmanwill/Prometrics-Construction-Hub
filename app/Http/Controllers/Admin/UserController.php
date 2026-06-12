<?php
 
 namespace App\Http\Controllers\Admin;
 
 use App\Http\Controllers\Controller;
 use App\Models\User;
 use Illuminate\Http\Request;
 use App\Traits\Auditable;
 use Illuminate\Support\Facades\Hash;
 
 class UserController extends Controller
 {
     use Auditable;
 
     /**
      * Display a listing of the resource.
      */
     public function index()
     {
         $users = User::paginate(10);
         return view('admin.users.index', compact('users'));
     }
 
     /**
      * Show the form for creating a new resource.
      */
     public function create()
     {
         return view('admin.users.create');
     }
 
     /**
      * Store a newly created resource in storage.
      */
     public function store(Request $request)
     {
         $validated = $request->validate([
             'name' => 'required|string|max:255',
             'email' => 'required|string|email|max:255|unique:users',
             'password' => 'required|string|min:8|confirmed',
             'role' => 'required|string|in:Super Admin,Operations Manager,Operator',
         ]);
 
         $user = User::create([
             'name' => $validated['name'],
             'email' => $validated['email'],
             'password' => Hash::make($validated['password']),
             'role' => $validated['role'],
         ]);
 
         $this->audit("CREATED_USER", "New administrator created: {$user->email} as {$user->role}.");
 
         return redirect()->route('admin.users.index')->with('success', 'Administrator created successfully.');
     }
 
     /**
      * Show the form for editing the specified resource.
      */
     public function edit(User $user)
     {
         return view('admin.users.edit', compact('user'));
     }
 
     /**
      * Update the specified resource in storage.
      */
     public function update(Request $request, User $user)
     {
         $validated = $request->validate([
             'name' => 'required|string|max:255',
             'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
             'password' => 'nullable|string|min:8|confirmed',
             'role' => 'required|string|in:Super Admin,Operations Manager,Operator',
         ]);

         if ($user->isSuperAdmin() && $validated['role'] !== User::ROLE_SUPER_ADMIN && $this->isLastSuperAdmin($user)) {
             return back()->withInput()->with('error', 'At least one Super Admin account must remain active.');
         }
 
         $user->name = $validated['name'];
         $user->email = $validated['email'];
         $user->role = $validated['role'];
 
         if ($request->filled('password')) {
             $user->password = Hash::make($validated['password']);
         }
 
         $user->save();
 
         $this->audit("UPDATED_USER", "Administrator updated: {$user->email}. Role: {$user->role}.");
 
         return redirect()->route('admin.users.index')->with('success', 'Administrator updated successfully.');
     }
 
     /**
      * Remove the specified resource from storage.
      */
     public function destroy(User $user)
     {
         if ($user->id === auth()->id()) {
             return back()->with('error', 'You cannot delete yourself.');
         }

         if ($user->isSuperAdmin() && $this->isLastSuperAdmin($user)) {
             return back()->with('error', 'At least one Super Admin account must remain active.');
         }
 
         $email = $user->email;
         $user->delete();
 
         $this->audit("DELETED_USER", "Administrator account deleted: {$email}.");
 
         return redirect()->route('admin.users.index')->with('success', 'Administrator deleted successfully.');
     }

     private function isLastSuperAdmin(User $user): bool
     {
         return User::where('role', User::ROLE_SUPER_ADMIN)
             ->whereKeyNot($user->id)
             ->doesntExist();
     }
 }
