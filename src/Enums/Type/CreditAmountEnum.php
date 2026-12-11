<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of the pretax credit amount referenced.
 *
 * Used by:
 * - credit_notes_pretax_credit_amount.Type
 * - invoices_resource_pretax_credit_amount.Type
 */
enum CreditAmountEnum: string
{
    case CreditBalanceTransaction = 'credit_balance_transaction';
    case Discount = 'discount';
}
