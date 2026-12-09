<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnLog;
use Illuminate\Http\Request;

class AdminReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturnLog::with(['order.user', 'payment']);

        if ($request->filled('q')) {
            $search = '%' . trim($request->q) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('return_number', 'like', $search)
                  ->orWhere('razorpay_refund_id', 'like', $search)
                  ->orWhere('razorpay_payment_id', 'like', $search)
                  ->orWhereHas('order', function ($oq) use ($search) {
                      $oq->where('reference_id', 'like', $search)
                         ->orWhere('recipient_name', 'like', $search);
                  })
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', $search)->orWhere('email', 'like', $search);
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cancelled_by')) {
            $query->where('cancelled_by', $request->cancelled_by);
        }

        $returnLogs = $query->latest()->paginate(15)->withQueryString();

        return view('admin.returns.index', compact('returnLogs'));
    }

    public function show($id)
    {
        $returnLog = ReturnLog::with(['order.user', 'order.items.product', 'payment'])->findOrFail($id);
        return view('admin.returns.show', compact('returnLog'));
    }
}
