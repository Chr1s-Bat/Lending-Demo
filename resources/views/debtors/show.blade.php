@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-8">Debtors Details</h1>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
        <!-- Left Column: Debtor Info -->
        <div class="md:col-span-5">
            <h2 class="text-sm font-bold text-gray-200 pb-2 border-b border-gray-400">
                Debtor Info:
            </h2>
            <table class="w-full text-sm text-left">
                <tbody class="divide-y divide-gray-500 border-b border-gray-500">
                    <tr>
                        <td class="py-3 text-gray-300 w-1/3">Last Name</td>
                        <td class="py-3 font-medium">{{ $debtor->last_name }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 text-gray-300">First Name</td>
                        <td class="py-3 font-medium">{{ $debtor->first_name }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 text-gray-300">Address</td>
                        <td class="py-3 font-medium">{{ $debtor->address }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 text-gray-300">Phone Number</td>
                        <td class="py-3 font-medium">{{ $debtor->phone_number }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Right Column: Loans Table -->
        <div class="md:col-span-7">
            <h2 class="text-sm font-bold text-gray-200 pb-2 border-b border-gray-400">
                Loans
            </h2>
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="text-gray-200 font-bold">
                        <th class="py-2">Loan ID</th>
                        <th class="py-2">Principal</th>
                        <th class="py-2">Type</th>
                        <th class="py-2">Terms</th>
                        <th class="py-2">Balance</th>
                    </tr>
                </thead>
                <tbody class="text-gray-200">
                    @forelse ($debtor->loans as $loan)
                        <tr>
                            <td class="py-1.5">{{ $loan->id }}</td>
                            <td class="py-1.5">{{ number_format($loan->principal, 2, '.', '') }}</td>
                            <td class="py-1.5">{{ $loan->type }}</td>
                            <td class="py-1.5">{{ $loan->terms }}</td>
                            <td class="py-1.5">{{ $loan->balance == 0 ? '0' : number_format($loan->balance, 0, '.', '') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-3 text-gray-400">No loans found for this debtor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
