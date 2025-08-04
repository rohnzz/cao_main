<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
//
public function showLoginForm(){

return view ('authentication.login');

}

public function ShowRegistration(){

return view('authentication.register');
}

public function processRegistration(Request $request){

$request->validate([
'name' => 'required|string|max:255',
'email' => 'required|email|unique:users,email',
'password' => 'required|min:6',
'role' => 'required|string|max:10',
]);

$user = User::create([
'name' => $request->name,
'email' => $request->email,
'password'=> $request->password,
'role' => $request->role,

]);

if (Auth::check()) {
    // If Superadmin is logged in and adds a user
    return redirect()->route('manage.users.index')->with('success', 'User added successfully!');
} else {
    // Public self-registration
    return redirect()->route('auth.register')->with('success', 'Registration successful!');
}
}


public function processLogin(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
        'role'     => 'required|string',
    ]);

    if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        $request->session()->regenerate();

        $user = Auth::user();
        if ($user->role === $request->role) {
            return redirect()->route('dashboard')->with('success', 'Welcome back!');
        } else {
            Auth::logout();
            return back()->with('failed', 'Selected role does not match your account role.');
        }
    }

    return back()->with('failed', 'Invalid login credentials.');
}


/*public function createFromAdmin(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role'     => 'required|in:admin,superadmin',
    ]);

    User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role'     => $request->role,
    ]);

    return redirect()->route('manage.users.create')->with('success', 'User successfully created.');

}*/


public function showCreateForm()
{
    return view('superadmin.users.create');
}


public function showUserList()
{
    $users = \App\Models\User::all();
    return view('superadmin.users.index', compact('users'));
}

public function editUser(User $user)
{
    return view('superadmin.users.edit', compact('user'));
}

public function updateUser(Request $request, User $user)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role' => 'required|in:superadmin,admin,student',
        'password' => 'nullable|min:6',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->role = $request->role;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('manage.users.index')->with('success', 'User updated successfully.');
}

public function destroyUser(User $user)
{
    if ($user->id === Auth::id()) {
        return redirect()->route('manage.users.index')->with('error', 'You cannot delete your own account.');
    }

    $user->delete();
    return redirect()->route('manage.users.index')->with('success', 'User deleted successfully.');
}




public function logout()
{
    Auth::logout();  
    session()->flash('success', 'You have been logged out.'); 
    return redirect()->route('login');
}

}