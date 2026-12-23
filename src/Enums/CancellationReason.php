<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CancellationReason: string
{
    case Expired = 'expired';
    case ProductUnavailable = 'product_unavailable';
    case Requested = 'requested';
}
