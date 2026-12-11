<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The bank_transfer type
 *
 * Used by:
 * - funding_instructions_bank_transfer.Type
 */
enum BankTransferEnum: string
{
    case EuBankTransfer = 'eu_bank_transfer';
    case JpBankTransfer = 'jp_bank_transfer';
}
