<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Code;

/**
 * Reason for the return.
 *
 * Used by:
 * - treasury_outbound_payments_resource_returned_status.Code
 * - treasury_outbound_transfers_resource_returned_details.Code
 * - V1.TestHelpers.Treasury.OutboundPayments.ById.ReturnResource.Post.Returned_details.Code
 * - V1.TestHelpers.Treasury.OutboundTransfers.ByOutboundTransfer.ReturnResource.Post.Returned_details.Code
 */
enum ReturnedStatusEnum: string
{
    case AccountClosed = 'account_closed';
    case AccountFrozen = 'account_frozen';
    case BankAccountRestricted = 'bank_account_restricted';
    case BankOwnershipChanged = 'bank_ownership_changed';
    case Declined = 'declined';
    case IncorrectAccountHolderName = 'incorrect_account_holder_name';
    case InvalidAccountNumber = 'invalid_account_number';
    case InvalidCurrency = 'invalid_currency';
    case NoAccount = 'no_account';
    case Other = 'other';
}
