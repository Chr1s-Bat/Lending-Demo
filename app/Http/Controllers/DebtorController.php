<?php

namespace App\Http\Controllers;

use App\Models\Debtor;
use Illuminate\Http\Request;

class DebtorController extends Controller
{
    public function index()
    {
        $debtors = Debtor::orderBy('id')->paginate(10);
        return view('debtors.index', compact('debtors'));
    }

    public function show(Debtor $debtor)
    {
        $debtor->load('loans');
        return view('debtors.show', compact('debtor'));
    }
}
