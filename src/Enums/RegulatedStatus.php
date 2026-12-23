<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RegulatedStatus: string
{
    case Regulated = 'regulated';
    case Unregulated = 'unregulated';
}
