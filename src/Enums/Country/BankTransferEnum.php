<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Country;

/**
 * The desired country code of the bank account information. Permitted values include: `DE`, `FR`, `IE`, or `NL`.
 *
 * Used by:
 * - invoice_payment_method_options_customer_balance_bank_transfer_eu_bank_transfer.Country
 * - payment_method_options_customer_balance_eu_bank_account.Country
 */
enum BankTransferEnum: string
{
    case BE = 'BE';
    case DE = 'DE';
    case ES = 'ES';
    case FR = 'FR';
    case IE = 'IE';
    case NL = 'NL';
}
