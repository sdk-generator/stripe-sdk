<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Climate;

enum OrderCancellationReason: string
{
    case Expired = 'expired';
    case ProductUnavailable = 'product_unavailable';
    case Requested = 'requested';
}
