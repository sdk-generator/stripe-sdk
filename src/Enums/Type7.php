<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type7: string
{
    case TransferAll = 'transfer_all';
    case TransferUpToAmount = 'transfer_up_to_amount';
}
