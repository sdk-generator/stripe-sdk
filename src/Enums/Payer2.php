<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Payer2: string
{
    case Account = 'account';
    case Application = 'application';
}
