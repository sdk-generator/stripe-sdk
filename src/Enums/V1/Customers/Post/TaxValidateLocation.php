<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Customers\Post;

enum TaxValidateLocation: string
{
    case Deferred = 'deferred';
    case Immediately = 'immediately';
}
