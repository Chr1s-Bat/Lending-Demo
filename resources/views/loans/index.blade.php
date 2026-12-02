@extends('layouts.app')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h1 class="text-3xl font-bold">Loans</h1>

        <!-- Filter Type Dropdown -->
        <form method="GET" action="{{ route('loans.index') }}" class="flex items-center space-x-3">
            <label for="type" class="text-sm font-semibold text-gray-200">
                Filter Type:
            </label>
            <select
                id="type"
                name="type"
                onchange="this.form.submit()"
                class="bg-[#2a2a2a] border border-gray-500 text-white text-sm rounded px-3 py-1.5 focus:outline-none focus:border-[#2bb3bc]"
            >
                <option value="" {{ empty($filterType) ? 'selected' : '' }}>All</option>
                <option value="weekly" {{ ($filterType ?? '') === 'weekly' ? 'selected' : '' }}>weekly</option>
                <option value="monthly" {{ ($filterType ?? '') === 'monthly' ? 'selected' : '' }}>monthly</option>
            </select>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-500 text-gray-200 font-bold">
                    <th class="py-3 px-3">ID</th>
                    <th class="py-3 px-3">Debtor</th>
                    <th class="py-3 px-3">Type</th>
                    <th class="py-3 px-3">Terms</th>
                    <th class="py-3 px-3">Principal</th>
                    <th class="py-3 px-3">Balance</th>
                    <th class="py-3 px-3 text-right">#</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @forelse ($loans as $index => $loan)
                    <tr class="hover:bg-gray-800">
                        <td class="py-3 px-3">{{ $loan->id }}</td>
                        <td class="py-3 px-3">
                            @if ($loan->debtor)
                                <a href="{{ route('debtors.show', $loan->debtor->id) }}" class="text-[#2bb3bc] hover:underline">
                                    {{ $loan->debtor->last_name }}, {{ $loan->debtor->first_name }}
                                </a>
                            @else
                                <span class="text-gray-400">N/A</span>
                            @endif
                        </td>
                        <td class="py-3 px-3">{{ $loan->type }}</td>
                        <td class="py-3 px-3">{{ $loan->terms }}</td>
                        <td class="py-3 px-3">{{ number_format($loan->principal, 2, '.', '') }}</td>
                        <td class="py-3 px-3">
                            {{ (float) $loan->balance == 0 ? '0' : number_format($loan->balance, 2, '.', '') }}
                        </td>
                        <td class="py-3 px-3 text-right text-gray-300">
                            {{ $loans->firstItem() + $index }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-6 text-center text-gray-400">
                            No loans found for this filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Bottom Page Selector -->
    @if ($loans->hasPages())
        <div class="mt-6 mb-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-300">
            <div>
                Showing <span class="font-semibold text-white">{{ $loans->firstItem() }}</span>
                to <span class="font-semibold text-white">{{ $loans->lastItem() }}</span>
                of <span class="font-semibold text-white">{{ $loans->total() }}</span> loans
            </div>

            <div class="flex flex-wrap items-center gap-1">
                @if ($loans->onFirstPage())
                    <span class="px-3 py-1.5 rounded bg-gray-800 text-gray-500 cursor-not-allowed">
                        &laquo; Prev
                    </span>
                @else
                    <a href="{{ $loans->previousPageUrl() }}"
                       class="px-3 py-1.5 rounded bg-gray-800 hover:bg-[#19878e] text-white transition">
                        &laquo; Prev
                    </a>
                @endif

                @foreach ($loans->getUrlRange(1, $loans->lastPage()) as $page => $url)
                    @if ($page == $loans->currentPage())
                        <span class="px-3 py-1.5 rounded bg-[#19878e] text-white font-bold">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="px-3 py-1.5 rounded bg-gray-800 hover:bg-gray-700 text-gray-200 transition">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                @if ($loans->hasMorePages())
                    <a href="{{ $loans->nextPageUrl() }}"
                       class="px-3 py-1.5 rounded bg-gray-800 hover:bg-[#19878e] text-white transition">
                        Next &raquo;
                    </a>
                @else
                    <span class="px-3 py-1.5 rounded bg-gray-800 text-gray-500 cursor-not-allowed">
                        Next &raquo;
                    </span>
                @endif
            </div>
        </div>
    @endif
@endsection
