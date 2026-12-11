<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Transaction type: `adjustment`, `applied_to_invoice`, `credit_note`, `initial`, `invoice_overpaid`, `invoice_too_large`, `invoice_too_small`, `unspent_receiver_credit`, `unapplied_from_invoice`, `checkout_session_subscription_payment`, or `checkout_session_subscription_payment_canceled`. See the [Customer Balance page](https://docs.stripe.com/billing/customer/balance#types) to learn more about transaction types.
 *
 * Used by:
 * - customer_balance_transaction.Type
 */
enum CustomerBalanceTransactionEnum: string
{
    case Adjustment = 'adjustment';
    case AppliedToInvoice = 'applied_to_invoice';
    case CheckoutSessionSubscriptionPayment = 'checkout_session_subscription_payment';
    case CheckoutSessionSubscriptionPaymentCanceled = 'checkout_session_subscription_payment_canceled';
    case CreditNote = 'credit_note';
    case Initial = 'initial';
    case InvoiceOverpaid = 'invoice_overpaid';
    case InvoiceTooLarge = 'invoice_too_large';
    case InvoiceTooSmall = 'invoice_too_small';
    case Migration = 'migration';
    case UnappliedFromInvoice = 'unapplied_from_invoice';
    case UnspentReceiverCredit = 'unspent_receiver_credit';
}
