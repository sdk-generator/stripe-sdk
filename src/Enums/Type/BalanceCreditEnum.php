<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of credit transaction.
 *
 * Used by:
 * - billing_credit_grants_resource_balance_credit.Type
 */
enum BalanceCreditEnum: string
{
    case CreditsApplicationInvoiceVoided = 'credits_application_invoice_voided';
    case CreditsGranted = 'credits_granted';
}
