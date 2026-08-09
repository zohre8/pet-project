<?php

namespace App\Http\Controllers\Admin\Wallet;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wallet\WalletChargeRequestStoreRequest;
use App\Models\BankInformation;
use App\Models\WalletChargeRequest;
use App\Services\PhotoService;
use App\Services\Wallet\WalletService;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index(WalletService $walletService)
    {
        $wallet = $walletService->walletOf(Auth::id());

        $transactions = $wallet->transactions()->latest()->get();
        $chargeRequests = WalletChargeRequest::with('receipt')->where('user_id', Auth::id())->latest()->get();
        $bank = BankInformation::find(1);
        return view('admin.wallet.index', compact('wallet', 'transactions', 'chargeRequests', 'bank'), ['title' => 'کیف پول من']);
    }

    public function storeChargeRequest(WalletChargeRequestStoreRequest $request)
    {
        try {

            $chargeRequest = WalletChargeRequest::create([
                'user_id' => Auth::id(),
                'requested_amount' => $request->requested_amount,
                'status' => 'pending',
            ]);

            PhotoService::upload($chargeRequest, $request->file('receipt'), 'assets/admin/uploads/wallet-receipts', 'receipt');

            return back()->with('flash_message', 'درخواست شارژ ثبت شد و پس از بررسی ادمین اعمال می‌شود');

        } catch (\Exception $e) {
            return back()->withInput()->with('err_message', 'برای ثبت درخواست به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
