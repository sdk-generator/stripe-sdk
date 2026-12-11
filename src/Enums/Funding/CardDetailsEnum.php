<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Funding;

/**
 * Card funding type. Can be `credit`, `debit`, `prepaid`, or `unknown`.
 *
 * Used by:
 * - payments_primitives_payment_records_resource_payment_method_card_details.Funding
 */
enum CardDetailsEnum: string
{
    case Credit = 'credit';
    case Debit = 'debit';
    case Prepaid = 'prepaid';
    case Unknown = 'unknown';
}
