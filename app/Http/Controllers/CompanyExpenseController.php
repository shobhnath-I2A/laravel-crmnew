<?php

namespace App\Http\Controllers;

use App\Models\CompanyExpense;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CompanyExpenseController extends Controller
{
    private const STATUSES = [1, 2];

    public function index(Request $request)
    {
        $validated = $request->validate([
            'startDate' => ['nullable', 'date_format:Y-m-d'],
            'endDate' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:startDate'],
            'keyword' => ['nullable', 'string', 'max:255'],
            'transectionType' => ['nullable', Rule::in(array_keys(config('company-expenses.types')))],
            'status' => ['nullable', Rule::in(self::STATUSES)],
        ]);

        $expensesQuery = CompanyExpense::query();

        if (!empty($validated['startDate'])) {
            $expensesQuery->whereDate('payment_date', '>=', $validated['startDate']);
        }

        if (!empty($validated['endDate'])) {
            $expensesQuery->whereDate('payment_date', '<=', $validated['endDate']);
        }

        if (!empty($validated['keyword'])) {
            $keyword = trim($validated['keyword']);
            $expensesQuery->where(function ($query) use ($keyword) {
                $query->where('remark', 'like', '%'.$keyword.'%');

                if (ctype_digit($keyword)) {
                    $query->orWhere('id', (int) $keyword);
                }
            });
        }

        if (!empty($validated['transectionType'])) {
            $expensesQuery->where('payment_type', $validated['transectionType']);
        }

        if (isset($validated['status'])) {
            $expensesQuery->where('status', $validated['status']);
        }

        $totalAmount = (clone $expensesQuery)->sum('amount');
        $paidAmount = (clone $expensesQuery)->where('status', 1)->sum('amount');
        $pendingAmount = (clone $expensesQuery)->where('status', 2)->sum('amount');
        $expenses = $expensesQuery->latest()->paginate(25)->withQueryString();
        $expenseTypes = config('company-expenses.types');

        return view('company-expense.company-expense', compact(
            'expenses',
            'expenseTypes',
            'totalAmount',
            'paidAmount',
            'pendingAmount',
        ));
    }

    public function create()
    {
        return view('company-expense.add-edit-expense', [
            'expenseTypes' => config('company-expenses.types'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedExpense($request);
        $validated['created_by'] = $request->user()->id;
        $validated['payment_type'] = $validated['paymentType'];
        unset($validated['paymentType']);

        $expense = CompanyExpense::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Expense added successfully.',
            'id' => $expense->id,
        ]);
    }

    public function edit(CompanyExpense $expense)
    {
        return view('company-expense.add-edit-expense', [
            'expense' => $expense,
            'expenseTypes' => config('company-expenses.types'),
        ]);
    }

    public function update(Request $request, CompanyExpense $expense)
    {
        $validated = $this->validatedExpense($request);
        $validated['payment_type'] = $validated['paymentType'];
        unset($validated['paymentType']);

        $expense->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Expense updated successfully.',
        ]);
    }

    public function destroy(CompanyExpense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('company-expense.index')
            ->with('success', 'Expense deleted successfully.');
    }

    private function validatedExpense(Request $request): array
    {
        return $request->validate([
            'paymentType' => ['required', Rule::in(array_keys(config('company-expenses.types')))],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'payment_date' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'remark' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
