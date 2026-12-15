@extends('layouts.app')

@section('content')
</div>
    <div class="wrapper" style="margin-left: 15px;margin-right: 15px;">
        <div class="container-fluid">
            <div class="main-content">
                {{-- Page Heading --}}
                <div class="newboxheading">
                    <div class="newhead"> Expenses
                        <div class="newoptionmenu">
                            <button type="button"
                                class="btn btn-secondary btn-lg"
                                onclick="openPopup('Add Expense','{{ route('company-expense.create') }}')" data-bs-backdrop="static">
                                Add Expense
                            </button>
                        </div>
                    </div>
                </div>
                <div class="row pt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body p-0">
                                {{-- Filters --}}
                                <div class="p-3 bg-light border-bottom">
                                    <form action="{{ url()->current() }}" method="GET">
                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-2">
                                                <label class="form-label">From Date</label>
                                                <input type="date"
                                                    class="form-control"
                                                    name="startDate"
                                                    id="startDate"
                                                    value="{{ request('startDate') }}"
                                                    placeholder="From">
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label">To Date</label>
                                                <input type="date"
                                                    class="form-control"
                                                    name="endDate"
                                                    id="endDate"
                                                    value="{{ request('endDate') }}"
                                                    placeholder="To">
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label">Keyword</label>
                                                <input type="text"
                                                    name="keyword"
                                                    class="form-control"
                                                    placeholder="Keyword"
                                                    value="{{ request('keyword') }}">
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label form-label">Expense Type</label>
                                                <select name="transectionType" class="form-control">
                                                    <option value="">All Type</option>
                                                    @foreach($expenseTypes as $typeId => $typeName)
                                                        <option value="{{ $typeId }}"
                                                            @selected(request('transectionType') == $typeId)>
                                                            {{ $typeName }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label">Status</label>
                                                <select name="status"class="form-control">
                                                    <option value="">All Status</option>
                                                    <option value="1"
                                                        @selected(request('status') == '1')>
                                                        Paid
                                                    </option>
                                                    <option value="2"
                                                        @selected(request('status') == '2')>
                                                        Pending
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="submit"
                                                    class="btn btn-secondary w-100">
                                                    <i class="fa fa-search"></i>
                                                    Search
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                {{-- Summary Cards --}}
                                <div class="p-3">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="statusbox" style="background:#655be6;">

                                                <div class="fs-3">
                                                    ₹ {{ number_format($totalAmount, 2) }}
                                                </div>
                                                Total Amount
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="statusbox"  style="background:#0cb5b5;">
                                                <div class="fs-3">
                                                    ₹ {{ number_format($paidAmount, 2) }}
                                                </div>
                                                Paid
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="statusbox" style="background:#e45555;">
                                                <div class="fs-3">
                                                    ₹ {{ number_format($pendingAmount, 2) }}
                                                </div>
                                                Pending
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Expense Table --}}
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0"
                                        style="border:1px solid #ddd;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Type</th>
                                                <th>Amount</th>
                                                <th>Remark</th>
                                                <th>Payment Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @forelse($expenses as $expense)
                                                <tr>
                                                    <td>{{ $expense->id }}</td>
                                                    <td>
                                                        {{ $expense->expense_type_name }}
                                                    </td>
                                                    <td>
                                                        ₹ {{ number_format($expense->amount, 2) }}
                                                    </td>
                                                    <td>
                                                        {{ $expense->remark ?? '-' }}
                                                    </td>
                                                    <td>
                                                        {{ $expense->payment_date?->format('d-m-Y') ?? '-' }}
                                                    </td>
                                                    <td>
                                                        @if($expense->status == 1)
                                                            <span class="badge bg-success">
                                                                Paid
                                                            </span>
                                                        @else
                                                            <span class="badge bg-warning text-dark">
                                                                Pending
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button type="button"
                                                            class="btn btn-sm btn-secondary"
                                                            onclick="openPopup('Edit Expense', '{{ route('company-expense.edit', $expense->id) }}')">
                                                            <i class="fa fa-pencil" aria-hidden="true"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @empty

                                                <tr>
                                                    <td colspan="7"
                                                        class="text-center text-muted py-5">
                                                        No Data Found
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                {{-- Pagination --}}
                                <div class="p-3">
                                    {{ $expenses->withQueryString()->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
