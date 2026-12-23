<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BalanceSettingsResourceAutomaticTransferRuleType: string
{
    case TransferAll = 'transfer_all';
    case TransferUpToAmount = 'transfer_up_to_amount';
}
