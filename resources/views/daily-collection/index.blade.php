@extends('layouts.app')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold">Daily Collection</h1>
            @if (!empty($selectedDate))
                <p class="text-sm text-gray-300 mt-1">
                    Showing payment allocations with due date:
                    <span class="font-semibold text-[#2bb3bc]">
                        {{ \Carbon\Carbon::parse($selectedDate)->format('F j, Y') }}
                    </span>
                </p>
            @else
                <p class="text-sm text-gray-400 mt-1">
                    Pick or type a date on the top right and click Go to search payment allocations across all people.
                </p>
            @endif
        </div>

        <!-- Top-Right Date Search + Go Button -->
        <form method="GET" action="{{ route('daily-collection.index') }}" class="flex items-center space-x-2">
            <input
                type="date"
                name="date"
                value="{{ $selectedDate }}"
                class="bg-[#2a2a2a] border border-gray-500 text-white text-sm rounded px-3 py-1.5 focus:outline-none focus:border-[#2bb3bc]"
            >
            <input type="hidden" name="sort" value="{{ $sortOrder }}">
            <button
                type="submit"
                class="bg-[#19878e] hover:bg-[#146c72] text-white text-sm font-semibold px-4 py-1.5 rounded transition cursor-pointer"
            >
                Go
            </button>
            @if (!empty($selectedDate))
                <a
                    href="{{ route('daily-collection.index', ['sort' => $sortOrder]) }}"
                    class="bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm px-3 py-1.5 rounded transition"
                >
                    All
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-500 text-gray-200 font-bold">
                    <th class="py-3 px-3">
                        <a href="{{ route('daily-collection.index', ['date' => $selectedDate, 'sort' => $sortOrder === 'asc' ? 'desc' : 'asc']) }}"
                           class="inline-flex items-center gap-1 hover:text-[#2bb3bc]">
                            <span>{{ $sortOrder === 'asc' ? '↑' : '↓' }}</span>
                            <span>Time</span>
                        </a>
                    </th>
                    <th class="py-3 px-3">Loan ID</th>
                    <th class="py-3 px-3">Debtor</th>
                    <th class="py-3 px-3">Amount</th>
                    <th class="py-3 px-3">Payment Allocation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700 align-top">
                @forelse ($collections as $collection)
                    @php
                        $debtorName = ($collection->loan && $collection->loan->debtor)
                            ? $collection->loan->debtor->first_name . ' ' . $collection->loan->debtor->last_name
                            : 'N/A';
                        $debtorId = ($collection->loan && $collection->loan->debtor)
                            ? $collection->loan->debtor->id
                            : null;
                        $allocLines = $collection->allocations->map(function ($alloc) {
                            return '#' . $alloc->installment->id
                                . ' ' . $alloc->installment->due_date->format('F j, Y')
                                . ' ' . number_format($alloc->amount_allocated, 0, '.', '')
                                . ' balance ' . number_format($alloc->remaining_balance, 0, '.', '');
                        })->values()->all();

                        $modalPayload = json_encode([
                            'time' => $collection->collected_at->format('g:i:s'),
                            'loan_id' => $collection->loan_id,
                            'debtor' => $debtorName,
                            'debtor_url' => $debtorId ? route('debtors.show', $debtorId) : null,
                            'amount' => number_format($collection->amount, 0, '.', ''),
                            'allocations' => $allocLines,
                        ]);
                    @endphp
                    <tr
                        data-collection="{{ $modalPayload }}"
                        onclick="openCollectionModal(JSON.parse(this.dataset.collection))"
                        class="hover:bg-gray-800 cursor-pointer"
                        title="Click to view details popup"
                    >
                        <td class="py-3 px-3 whitespace-nowrap">
                            {{ $collection->collected_at->format('g:i:s') }}
                        </td>
                        <td class="py-3 px-3">
                            {{ $collection->loan_id }}
                        </td>
                        <td class="py-3 px-3" onclick="event.stopPropagation()">
                            @if ($debtorId)
                                <a href="{{ route('debtors.show', $debtorId) }}" class="text-[#2bb3bc] hover:underline">
                                    {{ $debtorName }}
                                </a>
                            @else
                                <span class="text-gray-400">N/A</span>
                            @endif
                        </td>
                        <td class="py-3 px-3 font-medium">
                            {{ number_format($collection->amount, 0, '.', '') }}
                        </td>
                        <td class="py-3 px-3">
                            <div class="space-y-1 font-mono text-xs sm:text-sm text-gray-200">
                                @forelse ($collection->allocations as $allocation)
                                    @php
                                        $isMatchedDate = !empty($selectedDate)
                                            && $allocation->installment->due_date->format('Y-m-d') === $selectedDate;
                                    @endphp
                                    <div class="{{ $isMatchedDate ? 'text-[#2bb3bc] font-bold' : '' }}">
                                        #{{ $allocation->installment->id }}
                                        {{ $allocation->installment->due_date->format('F j, Y') }}
                                        {{ number_format($allocation->amount_allocated, 0, '.', '') }}
                                        balance {{ number_format($allocation->remaining_balance, 0, '.', '') }}
                                    </div>
                                @empty
                                    <span class="text-gray-400">No allocations</span>
                                @endforelse
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-400">
                            No payment allocations found for
                            {{ !empty($selectedDate) ? \Carbon\Carbon::parse($selectedDate)->format('F j, Y') : 'this selection' }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Bottom Page Selector -->
    @if ($collections->hasPages())
        <div class="mt-6 mb-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-300">
            <div>
                Showing <span class="font-semibold text-white">{{ $collections->firstItem() }}</span>
                to <span class="font-semibold text-white">{{ $collections->lastItem() }}</span>
                of <span class="font-semibold text-white">{{ $collections->total() }}</span> results
            </div>

            <div class="flex flex-wrap items-center gap-1">
                @if ($collections->onFirstPage())
                    <span class="px-3 py-1.5 rounded bg-gray-800 text-gray-500 cursor-not-allowed">&laquo; Prev</span>
                @else
                    <a href="{{ $collections->previousPageUrl() }}" class="px-3 py-1.5 rounded bg-gray-800 hover:bg-[#19878e] text-white transition">&laquo; Prev</a>
                @endif

                @foreach ($collections->getUrlRange(1, $collections->lastPage()) as $page => $url)
                    @if ($page == $collections->currentPage())
                        <span class="px-3 py-1.5 rounded bg-[#19878e] text-white font-bold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1.5 rounded bg-gray-800 hover:bg-gray-700 text-gray-200 transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($collections->hasMorePages())
                    <a href="{{ $collections->nextPageUrl() }}" class="px-3 py-1.5 rounded bg-gray-800 hover:bg-[#19878e] text-white transition">Next &raquo;</a>
                @else
                    <span class="px-3 py-1.5 rounded bg-gray-800 text-gray-500 cursor-not-allowed">Next &raquo;</span>
                @endif
            </div>
        </div>
    @endif

    <!-- Popup Modal for Collection Details -->
    <div id="collectionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 px-4" onclick="closeCollectionModal()">
        <div class="bg-[#252525] border border-gray-600 rounded-lg max-w-lg w-full p-6 shadow-xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-gray-700 pb-3 mb-4">
                <h2 class="text-lg font-bold text-white">Collection & Payment Allocation</h2>
                <button type="button" onclick="closeCollectionModal()" class="text-gray-400 hover:text-white text-xl leading-none cursor-pointer">
                    &times;
                </button>
            </div>

            <div class="grid grid-cols-2 gap-3 text-sm mb-4">
                <div>
                    <span class="text-gray-400 block">Time</span>
                    <span id="modalTime" class="font-semibold text-white"></span>
                </div>
                <div>
                    <span class="text-gray-400 block">Loan ID</span>
                    <span id="modalLoanId" class="font-semibold text-white"></span>
                </div>
                <div>
                    <span class="text-gray-400 block">Debtor</span>
                    <span id="modalDebtor" class="font-semibold text-[#2bb3bc]"></span>
                </div>
                <div>
                    <span class="text-gray-400 block">Amount</span>
                    <span id="modalAmount" class="font-semibold text-white"></span>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-gray-400 block mb-2">
                    Payment Allocation
                </span>
                <div id="modalAllocations" class="bg-[#1b1b1b] border border-gray-700 rounded p-3 font-mono text-xs sm:text-sm text-gray-200 space-y-1"></div>
            </div>

            <div class="mt-5 flex justify-end">
                <button type="button" onclick="closeCollectionModal()" class="bg-[#19878e] hover:bg-[#146c72] text-white text-sm font-semibold px-4 py-1.5 rounded cursor-pointer">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function openCollectionModal(data) {
            document.getElementById('modalTime').textContent = data.time;
            document.getElementById('modalLoanId').textContent = data.loan_id;
            document.getElementById('modalAmount').textContent = data.amount;

            const debtorEl = document.getElementById('modalDebtor');
            if (data.debtor_url) {
                debtorEl.innerHTML = `<a href="${data.debtor_url}" class="hover:underline">${data.debtor}</a>`;
            } else {
                debtorEl.textContent = data.debtor;
            }

            const allocContainer = document.getElementById('modalAllocations');
            if (data.allocations && data.allocations.length > 0) {
                allocContainer.innerHTML = data.allocations.map(line => `<div>${line}</div>`).join('');
            } else {
                allocContainer.innerHTML = '<div class="text-gray-400">No allocations</div>';
            }

            const modal = document.getElementById('collectionModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCollectionModal() {
            const modal = document.getElementById('collectionModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection