<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * When the mandate is revoked on the Bacs network this field displays the reason for the revocation.
 *
 * Used by:
 * - mandate_bacs_debit.Revocation_reason
 */
enum RevocationReasonEnum: string
{
    case AccountClosed = 'account_closed';
    case BankAccountRestricted = 'bank_account_restricted';
    case BankOwnershipChanged = 'bank_ownership_changed';
    case CouldNotProcess = 'could_not_process';
    case DebitNotAuthorized = 'debit_not_authorized';
}
