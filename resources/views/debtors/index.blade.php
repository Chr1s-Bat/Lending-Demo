@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Debtors List</h1>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-500 text-gray-200 font-bold">
                    <th class="py-3 px-2">ID</th>
                    <th class="py-3 px-2">Last Name</th>
                    <th class="py-3 px-2">First Name</th>
                    <th class="py-3 px-2">Address</th>
                    <th class="py-3 px-2">Phone Number</th>
                    <th class="py-3 px-2">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @foreach ($debtors as $debtor)
                    <tr class="hover:bg-gray-800">
                        <td class="py-3 px-2">{{ $debtor->id }}</td>
                        <td class="py-3 px-2">{{ $debtor->last_name }}</td>
                        <td class="py-3 px-2">{{ $debtor->first_name }}</td>
                        <td class="py-3 px-2">{{ $debtor->address }}</td>
                        <td class="py-3 px-2">{{ $debtor->phone_number }}</td>
                        <td class="py-3 px-2">
                            <a href="{{ route('debtors.show', $debtor->id) }}" class="text-[#2bb3bc] hover:underline">
                                View Details
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Bottom Page Selector -->
    @if ($debtors->hasPages())
        <div class="mt-6 mb-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-300">
            <div>
                Showing <span class="font-semibold text-white">{{ $debtors->firstItem() }}</span>
                to <span class="font-semibold text-white">{{ $debtors->lastItem() }}</span>
                of <span class="font-semibold text-white">{{ $debtors->total() }}</span> debtors
            </div>

            <div class="flex items-center space-x-1">
                {{-- Previous Page Link --}}
                @if ($debtors->onFirstPage())
                    <span class="px-3 py-1.5 rounded bg-gray-800 text-gray-500 cursor-not-allowed">
                        &laquo; Prev
                    </span>
                @else
                    <a href="{{ $debtors->previousPageUrl() }}"
                       class="px-3 py-1.5 rounded bg-gray-800 hover:bg-[#19878e] text-white transition">
                        &laquo; Prev
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($debtors->getUrlRange(1, $debtors->lastPage()) as $page => $url)
                    @if ($page == $debtors->currentPage())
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

                {{-- Next Page Link --}}
                @if ($debtors->hasMorePages())
                    <a href="{{ $debtors->nextPageUrl() }}"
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
