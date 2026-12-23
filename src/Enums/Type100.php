<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type100: string
{
    case Custom = 'custom';
    case Express = 'express';
    case Standard = 'standard';
}
