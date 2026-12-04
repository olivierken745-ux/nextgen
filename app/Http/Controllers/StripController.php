<?php

namespace App\Http\Controllers;

use App\Address;
use App\FailedTranscations;
use App\Invoice;
use Auth;
use Cartalyst\Stripe\Laravel\Facades\Stripe;
use Crypt;
use Illuminate\Http\Request;
use Validator;

class StripController extends Controller
{

    public function stripayment(Request $request)
{
    require_once 'price.php';

    $amount = round(Crypt::decrypt($request->amount), 2);

    $validator = Validator::make($request->all(), [
        'payment_method_id' => 'required',
        'amount' => 'required',
    ]);

    if (!$validator->passes()) {
        notify()->error(__("Payment details are incomplete !"));
        return redirect(route('order.review'));
    }

    $cart_table = Auth::user()->cart;
    $total = getcarttotal();
    $total = sprintf("%.2f", $total * $conversion_rate);

    if (round($request->actualtotal, 2) != $total) {
        notify()->error(__('Payment has been modifed !'), __('Please try again !'));
        return redirect(route('order.review'));
    }

    $inv_cus = get_invoice_settings();
    $order_id = uniqid();
    
    $stripe = Stripe::make(env('STRIPE_SECRET'));

    if ($stripe == '' || $stripe == null) {
        notify()->error(__("Stripe key not found !"), __('Error'));
        return redirect(route('order.review'));
    }

    try {
        $address = Address::findorfail(session()->get('address'));

        // Create or get customer
        if (auth()->user()->stripe_id == '' || auth()->user()->stripe_id == null) {
            $customer = $stripe->customers()->create([
                'email' => auth()->user()->email,
                'name' => auth()->user()->name,
                'address' => [
                    'line1' => $address->address,
                    'postal_code' => $address->pin_code,
                    'city' => $address->getcity->name,
                    'state' => $address->getstate->name,
                    'country' => $address->getCountry->iso
                ],
            ]);

            auth()->user()->update([
                'stripe_id' => $customer['id'],
            ]);
        }

        // Create payment intent with payment method
        $payment = $stripe->paymentIntents()->create([
            'currency' => session()->get('currency')['id'],
            'amount' => $amount,
            'payment_method' => $request->payment_method_id,
            'payment_method_types' => ['card'],
            'confirm' => true,
            'description' => "Payment For Order " . ($inv_cus->order_prefix ?? 'ORD') . " $order_id",
            'return_url' => url('/stripe/3ds'),
            'shipping' => [
                'name' => $address->name,
                'address' => [
                    'line1' => $address->address,
                    'postal_code' => $address->pin_code,
                    'city' => $address->getcity->name,
                    'state' => $address->getstate->name,
                    'country' => $address->getCountry->iso
                ],
            ],
        ]);

        if ($payment['status'] === 'succeeded') {
            $txn_id = $payment['charges']['data'][0]['id'];
            $payment_status = 'yes';
            $checkout = new PlaceOrderController;
            return $checkout->placeorder($txn_id, 'Stripe', $order_id, $payment_status);

        } elseif ($payment['status'] === 'requires_action') {
            if (isset($payment['next_action']['redirect_to_url']['url'])) {
                $redirect = $payment['next_action']['redirect_to_url']['url'];
                return redirect($redirect, 301);
            } else {
                notify()->error(__('Payment failed'), __('Redirect url not found !'));
                return redirect(route('order.review'));
            }
        } else {
            $failedTranscations = new FailedTranscations;
            $failedTranscations->txn_id = 'STRIPE_FAILED_' . str_random(5);
            $failedTranscations->user_id = auth()->id();
            $failedTranscations->save();
            notify()->error('Payment failed');
            return redirect(route('order.review'));
        }

    } catch (\Exception $e) {
        notify()->error($e->getMessage());
        $failedTranscations = new FailedTranscations;
        $failedTranscations->txn_id = 'STRIPE_FAILED_' . str_random(5);
        $failedTranscations->user_id = auth()->id();
        $failedTranscations->save();
        return redirect(route('order.review'));
    }
}

    public function complete3ds(Request $request)
    {

        $stripe = Stripe::make(env('STRIPE_SECRET'));

        $result = $stripe->paymentIntents()->find($request->payment_intent);

        if ($result['status'] === 'succeeded') {

            $txn_id = $result['charges']['data'][0]['id'];

            $order_id = uniqid();

            $payment_status = 'yes';

            $checkout = new PlaceOrderController;

            return $checkout->placeorder($txn_id, 'Stripe', $order_id, $payment_status);

        } else {
            $error = $result['last_payment_error']['message'];
            notify()->error($error);
            $failedTranscations = new FailedTranscations;
            $failedTranscations->txn_id = $result['id'];
            $failedTranscations->user_id = auth()->id();
            $failedTranscations->save();

            return redirect(route('order.review'));

        }

    }

}
