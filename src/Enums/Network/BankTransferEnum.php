<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The banking network used for this funding.
 *
 * Used by:
 * - customer_balance_resource_cash_balance_transaction_resource_funded_transaction_resource_bank_transfer_resource_us_bank_transfer.Network
 */
enum BankTransferEnum: string
{
    case Ach = 'ach';
    case DomesticWireUs = 'domestic_wire_us';
    case Swift = 'swift';
}
