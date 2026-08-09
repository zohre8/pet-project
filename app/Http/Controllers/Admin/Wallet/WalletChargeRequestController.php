<?php

namespace App\Http\Controllers\Admin\Wallet;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wallet\WalletChargeApproveRequest;
use App\Models\BankInformation;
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

        $bank = BankInformation::find(1);

        return view('admin.wallet.wallet-charge-request.index', compact('items', 'bank'), ['title' => 'درخواست‌های شارژ کیف پول']);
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

    public function bank_information(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cart' => 'required|string|digits:16',
        ], [
            'name.required' => 'نام صاحب حساب الزامی است.',
            'name.max' => 'نام صاحب حساب نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'cart.required' => 'شماره کارت الزامی است.',
            'cart.digits' => 'شماره کارت باید دقیقاً ۱۶ رقم باشد.',
        ]);
        $bankInformation = BankInformation::find($id);
        $bankInformation->update([
            'cart' => $request->cart,
            'name' => $request->name,
        ]);
        return back()->with('flash_message', 'اطلاعات حساب بانکی با موفقیت ویرایش شد');
    }
}
