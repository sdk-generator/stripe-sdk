<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BillingCreditGrantsResourceBalanceCreditType: string
{
    case CreditsApplicationInvoiceVoided = 'credits_application_invoice_voided';
    case CreditsGranted = 'credits_granted';
}
