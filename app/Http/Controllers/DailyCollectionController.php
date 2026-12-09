<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use Illuminate\Http\Request;

class DailyCollectionController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $request->query('date');
        $sortOrder = $request->query('sort', 'asc') === 'desc' ? 'desc' : 'asc';

        $query = Collection::with(['loan.debtor', 'allocations.installment'])
            ->orderBy('collected_at', $sortOrder);

        if (!empty($selectedDate)) {
            $query->whereHas('allocations.installment', function ($q) use ($selectedDate) {
                $q->whereDate('due_date', $selectedDate);
            });
        }

        $collections = $query->paginate(10)->withQueryString();

        return view('daily-collection.index', compact('collections', 'selectedDate', 'sortOrder'));
    }
}