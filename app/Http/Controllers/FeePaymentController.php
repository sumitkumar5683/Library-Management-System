<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\FeeType;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeePaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = FeePayment::with(['member', 'feeType', 'collector']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('member', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('member_id', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'overdue') {
                $query->overdue();
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('fee_type')) {
            $query->where('fee_type_id', $request->fee_type);
        }

        $payments = $query->latest()->paginate(15);
        $feeTypes = FeeType::active()->get();

        // Stats
        $stats = [
            'total_collected' => FeePayment::paid()->sum('paid_amount'),
            'pending_amount' => FeePayment::pending()->sum('balance'),
            'overdue_count' => FeePayment::overdue()->count(),
            'this_month' => FeePayment::whereMonth('paid_date', now()->month)
                ->whereYear('paid_date', now()->year)
                ->sum('paid_amount'),
        ];

        return view('fees.payments.index', compact('payments', 'feeTypes', 'stats'));
    }

    public function create()
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $feeTypes = FeeType::active()->get();

        return view('fees.payments.create', compact('members', 'feeTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'fee_type_id' => 'required|exists:fee_types,id',
            'amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'payment_method' => 'nullable|in:cash,card,upi,bank_transfer,online',
            'transaction_id' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
        ]);

        $validated['discount'] = $validated['discount'] ?? 0;
        $validated['paid_amount'] = $validated['paid_amount'] ?? 0;

        if ($validated['paid_amount'] > 0) {
            $validated['collected_by'] = Auth::id();
            $validated['paid_date'] = now();
        }

        FeePayment::create($validated);

        return redirect()->route('fee-payments.index')->with('success', 'Fee payment created successfully.');
    }

    public function show(FeePayment $feePayment)
    {
        $feePayment->load(['member', 'feeType', 'collector']);

        return view('fees.payments.show', compact('feePayment'));
    }

    public function edit(FeePayment $feePayment)
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $feeTypes = FeeType::active()->get();

        return view('fees.payments.edit', compact('feePayment', 'members', 'feeTypes'));
    }

    public function update(Request $request, FeePayment $feePayment)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'fee_type_id' => 'required|exists:fee_types,id',
            'amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        $validated['discount'] = $validated['discount'] ?? 0;

        $feePayment->update($validated);

        return redirect()->route('fee-payments.index')->with('success', 'Fee payment updated successfully.');
    }

    public function destroy(FeePayment $feePayment)
    {
        $feePayment->delete();

        return redirect()->route('fee-payments.index')->with('success', 'Fee payment deleted successfully.');
    }

    public function collectPayment(Request $request, FeePayment $feePayment)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $feePayment->balance,
            'payment_method' => 'required|in:cash,card,upi,bank_transfer,online',
            'transaction_id' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
        ]);

        $feePayment->paid_amount += $validated['amount'];
        $feePayment->payment_method = $validated['payment_method'];
        $feePayment->transaction_id = $validated['transaction_id'] ?? $feePayment->transaction_id;
        $feePayment->remarks = $validated['remarks'] ?? $feePayment->remarks;
        $feePayment->collected_by = Auth::id();

        $feePayment->save();

        return back()->with('success', '₹' . number_format($validated['amount'], 2) . ' collected successfully.');
    }

    public function overdue()
    {
        $payments = FeePayment::with(['member', 'feeType'])
            ->overdue()
            ->latest('due_date')
            ->paginate(15);

        return view('fees.payments.overdue', compact('payments'));
    }

    public function memberFees(Member $member)
    {
        $payments = FeePayment::with('feeType')
            ->where('member_id', $member->id)
            ->latest()
            ->paginate(10);

        $stats = [
            'total_fees' => FeePayment::where('member_id', $member->id)->sum('amount'),
            'total_paid' => FeePayment::where('member_id', $member->id)->sum('paid_amount'),
            'total_balance' => FeePayment::where('member_id', $member->id)->sum('balance'),
        ];

        return view('fees.payments.member', compact('member', 'payments', 'stats'));
    }

    public function receipt(FeePayment $feePayment)
    {
        $feePayment->load(['member', 'feeType', 'collector']);

        return view('fees.payments.receipt', compact('feePayment'));
    }
}
