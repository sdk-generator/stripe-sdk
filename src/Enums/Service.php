<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Service: string
{
    case Express = 'express';
    case Priority = 'priority';
    case Standard = 'standard';
}
