<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Http\Controllers\WebhookController as CashierWebhookController;

class StripeWebhookController extends CashierWebhookController
{
    /**
     * Handle a customer subscription updated event.
     */
    public function handleCustomerSubscriptionUpdated(array $payload): void
    {
        parent::handleCustomerSubscriptionUpdated($payload);

        $stripeSubscription = $payload['data']['object'];
        Log::info('Subscription updated', [
            'stripe_id' => $stripeSubscription['id'],
            'status'    => $stripeSubscription['status'],
        ]);
    }

    /**
     * Handle a customer subscription deleted event.
     */
    public function handleCustomerSubscriptionDeleted(array $payload): void
    {
        parent::handleCustomerSubscriptionDeleted($payload);

        $stripeSubscription = $payload['data']['object'];
        Log::info('Subscription cancelled/deleted', [
            'stripe_id' => $stripeSubscription['id'],
        ]);
    }

    /**
     * Handle an invoice payment succeeded event.
     */
    public function handleInvoicePaymentSucceeded(array $payload): void
    {
        $invoice = $payload['data']['object'];
        Log::info('Invoice payment succeeded', [
            'customer'   => $invoice['customer'],
            'amount'     => $invoice['amount_paid'],
        ]);
    }

    /**
     * Handle an invoice payment failed event.
     */
    public function handleInvoicePaymentFailed(array $payload): void
    {
        $invoice = $payload['data']['object'];
        Log::warning('Invoice payment failed', [
            'customer' => $invoice['customer'],
            'amount'   => $invoice['amount_due'],
        ]);
    }
}
