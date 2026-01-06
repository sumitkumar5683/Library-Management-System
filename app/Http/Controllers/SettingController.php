<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'library_name' => Setting::get('library_name', 'My Private Library'),
            'fine_per_day' => Setting::get('fine_per_day', 5),
            'default_loan_days' => Setting::get('default_loan_days', 14),
            'max_books_standard' => Setting::get('max_books_standard', 5),
            'max_books_premium' => Setting::get('max_books_premium', 10),
            'max_books_student' => Setting::get('max_books_student', 3),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'library_name' => 'required|string|max:255',
            'fine_per_day' => 'required|numeric|min:0',
            'default_loan_days' => 'required|integer|min:1|max:60',
            'max_books_standard' => 'required|integer|min:1|max:20',
            'max_books_premium' => 'required|integer|min:1|max:30',
            'max_books_student' => 'required|integer|min:1|max:10',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, is_numeric($value) ? 'number' : 'string');
        }

        return back()->with('success', 'Settings updated successfully.');
    }

    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('settings.users', compact('users'));
    }

    public function createUser()
    {
        return view('settings.create-user');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('settings.users')
            ->with('success', 'User created successfully.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }
}
