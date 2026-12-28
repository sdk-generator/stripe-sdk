<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CardRegulatedStatus: string
{
    case Regulated = 'regulated';
    case Unregulated = 'unregulated';
}
