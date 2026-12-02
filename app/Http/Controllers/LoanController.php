<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $filterType = $request->query('type');

        $query = Loan::with('debtor')->orderBy('id');

        if (!empty($filterType) && in_array($filterType, ['weekly', 'monthly'], true)) {
            $query->where('type', $filterType);
        }

        $loans = $query->paginate(10)->withQueryString();

        return view('loans.index', compact('loans', 'filterType'));
    }
}
