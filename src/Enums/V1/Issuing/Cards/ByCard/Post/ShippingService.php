<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Cards\ByCard\Post;

enum ShippingService: string
{
    case Express = 'express';
    case Priority = 'priority';
    case Standard = 'standard';
}
