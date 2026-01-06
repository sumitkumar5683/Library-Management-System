<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::withCount('activeBorrowings');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('membership_type')) {
            $query->where('membership_type', $request->membership_type);
        }

        $members = $query->latest()->paginate(12);

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'membership_type' => 'required|in:standard,premium,student',
            'membership_start' => 'required|date',
            'membership_end' => 'required|date|after:membership_start',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        }

        // Generate member ID
        $lastMember = Member::orderByDesc('id')->first();
        $nextId = $lastMember ? $lastMember->id + 1 : 1;
        $validated['member_id'] = 'LIB-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member added successfully.');
    }

    public function show(Member $member)
    {
        $member->load([
            'borrowings' => function ($query) {
                $query->with('book')->latest()->take(10);
            }
        ]);

        $stats = [
            'total_borrowed' => $member->borrowings()->count(),
            'currently_borrowed' => $member->activeBorrowings()->count(),
            'overdue' => $member->borrowings()->overdue()->count(),
            'total_fines' => $member->borrowings()->where('fine_paid', false)->sum('fine_amount'),
        ];

        return view('members.show', compact('member', 'stats'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'membership_type' => 'required|in:standard,premium,student',
            'membership_start' => 'required|date',
            'membership_end' => 'required|date|after:membership_start',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:active,expired,suspended',
        ]);

        if ($request->hasFile('photo')) {
            if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        }

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        if ($member->activeBorrowings()->count() > 0) {
            return redirect()->route('members.index')
                ->with('error', 'Cannot delete member with active borrowings.');
        }

        if ($member->photo) {
            Storage::disk('public')->delete($member->photo);
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Member deleted successfully.');
    }
}
