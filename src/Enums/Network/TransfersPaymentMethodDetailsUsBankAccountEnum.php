<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * Used by:
 * - bank_connections_resource_account_number_details.Supported_networksItem
 * - inbound_transfers_payment_method_details_us_bank_account.Network
 * - topup_resource_us_bank_account.Network
 * - V1.TestHelpers.Treasury.ReceivedDebits.Post.Network
 * - V1.Topups.Post.Payment_method_options.Us_bank_account.Network
 */
enum TransfersPaymentMethodDetailsUsBankAccountEnum: string
{
    case Ach = 'ach';
}
