<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of financial address
 *
 * Used by:
 * - funding_instructions_bank_transfer_financial_address.Type
 */
enum TransferFinancialAddressEnum: string
{
    case Aba = 'aba';
    case Iban = 'iban';
    case SortCode = 'sort_code';
    case Spei = 'spei';
    case Swift = 'swift';
    case Zengin = 'zengin';
}
