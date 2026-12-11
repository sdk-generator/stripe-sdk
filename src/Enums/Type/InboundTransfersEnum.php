<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the payment method used in the InboundTransfer.
 *
 * Used by:
 * - inbound_transfers.Type
 * - V1.TestHelpers.Treasury.ReceivedCredits.Post.Initiating_payment_method_details.Type
 * - V1.TestHelpers.Treasury.ReceivedDebits.Post.Initiating_payment_method_details.Type
 */
enum InboundTransfersEnum: string
{
    case UsBankAccount = 'us_bank_account';
}
