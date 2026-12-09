<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Contract;
use App\Models\Payment;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function show(Contract $contract)
    {
        $this->authorizeView($contract);

        return view('contract', [
            'contract' => $contract->load(['booking.property', 'booking.renter', 'payments']),
        ]);
    }

    public function sign(Request $request, Contract $contract)
    {
        $this->authorizeView($contract);
        $user = $request->user();
        $booking = $contract->booking;

        if ($user->id === $booking->renter_id) {
            $contract->update(['renter_signed_at' => now()]);
        } elseif ($user->id === $booking->property->owner_id) {
            $contract->update(['owner_signed_at' => now()]);
        } else {
            abort(403, 'التوقيع متاح لطرفي العقد فقط.');
        }

        if ($contract->fresh()->isSigned()) {
            $contract->update(['contract_status' => 'active']);
            $booking->update(['booking_status' => 'confirmed']);
            $booking->property->update(['property_status' => 'rented']);
        }

        AuditLog::record('contract', $contract->id, 'signed', null, ['by' => role_label($user->roleCode())]);

        $counterpart = $user->id === $booking->renter_id ? $booking->property->owner_id : $booking->renter_id;
        \App\Models\Notification::notifyUser(
            $counterpart,
            'تم توقيع العقد '.$contract->contract_number,
            $contract->fresh()->isSigned() ? 'العقد ساري الآن.' : 'بانتظار توقيعك لإتمام العقد.'
        );

        return back()->with('status', 'تم توقيع العقد.');
    }

    public function storePayment(Request $request, Contract $contract)
    {
        abort_unless($request->user()->hasRole('admin'), 403);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', 'in:cash,bank_transfer,wallet'],
            'due_date' => ['required', 'date'],
        ], [], ['amount' => 'المبلغ', 'method' => 'طريقة الدفع', 'due_date' => 'تاريخ الاستحقاق']);

        Payment::create([
            'contract_id' => $contract->id,
            'amount' => $data['amount'],
            'method' => $data['method'],
            'due_date' => $data['due_date'],
            'payment_status' => 'due',
        ]);

        return back()->with('status', 'تم تسجيل دفعة مستحقة على العقد.');
    }

    public function markPaid(Request $request, Payment $payment)
    {
        abort_unless($request->user()->hasRole('admin'), 403);
        $payment->update(['payment_status' => 'paid', 'paid_at' => now()]);
        AuditLog::record('payment', $payment->id, 'marked_paid');

        return back()->with('status', 'تم تسجيل الدفعة كمدفوعة.');
    }

    private function authorizeView(Contract $contract): void
    {
        $user = auth()->user();
        $booking = $contract->booking;

        abort_unless(
            $user->hasRole('admin') || $user->id === $booking->renter_id || $user->id === $booking->property->owner_id,
            403
        );
    }
}
