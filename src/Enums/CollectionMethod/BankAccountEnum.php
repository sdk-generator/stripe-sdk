<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CollectionMethod;

/**
 * Mandate collection method
 *
 * Used by:
 * - mandate_us_bank_account.Collection_method
 * - payment_method_options_us_bank_account_mandate_options.Collection_method
 */
enum BankAccountEnum: string
{
    case Paper = 'paper';
}
