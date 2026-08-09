<?php

namespace App\Http\Controllers\Admin\Wallet;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wallet\WalletChargeApproveRequest;
use App\Models\WalletChargeRequest;
use App\Services\Wallet\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletChargeRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:wallet_charge_review');
    }

    public function index(Request $request)
    {
        $items = WalletChargeRequest::with(['user', 'receipt'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        return view('admin.wallet.wallet-charge-request.index', compact('items'), ['title' => 'درخواست‌های شارژ کیف پول']);
    }

    public function approve(WalletChargeApproveRequest $request, $id, WalletService $walletService)
    {
        $chargeRequest = WalletChargeRequest::where('status', 'pending')->findOrFail($id);

        try {
            $walletService->approveChargeRequest($chargeRequest, $request->approved_amount, Auth::id(), $request->admin_note);
            return back()->with('flash_message', 'درخواست تایید و کیف پول کاربر شارژ شد');
        } catch (\Exception $e) {
            return back()->with('err_message', 'برای تایید به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function reject(Request $request, $id, WalletService $walletService)
    {
        $request->validate(['admin_note' => 'required|string|max:255']);

        $chargeRequest = WalletChargeRequest::where('status', 'pending')->findOrFail($id);

        $walletService->rejectChargeRequest($chargeRequest, Auth::id(), $request->admin_note);

        return back()->with('flash_message', 'درخواست رد شد');
    }
}
