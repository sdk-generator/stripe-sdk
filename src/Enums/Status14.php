<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status14: string
{
    case FeeAcknowledged = 'fee_acknowledged';
    case RequiresFeeAcknowledgement = 'requires_fee_acknowledgement';
}
