<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DisputeType: string
{
    case Chargeback = 'chargeback';
    case Claim = 'claim';
}
