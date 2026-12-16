<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('kasir.payments.index', [
            'payments' => Payment::with(['transaction', 'user'])
                ->latest('tanggal_pembayaran')
                ->paginate(10),
        ]);
    }
}
