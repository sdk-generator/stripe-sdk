<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AccountType;

/**
 * The type of account being debited or credited
 *
 * Used by:
 * - payment_method_details_card_present_receipt.Account_type
 */
enum CardPresentReceiptEnum: string
{
    case Checking = 'checking';
    case Credit = 'credit';
    case Prepaid = 'prepaid';
    case Unknown = 'unknown';
}
