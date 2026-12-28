<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingCardShippingService: string
{
    case Express = 'express';
    case Priority = 'priority';
    case Standard = 'standard';
}
