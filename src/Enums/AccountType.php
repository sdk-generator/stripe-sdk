<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountType: string
{
    case Custom = 'custom';
    case Express = 'express';
    case None = 'none';
    case Standard = 'standard';
}
