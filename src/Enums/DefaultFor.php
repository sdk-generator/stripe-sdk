<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DefaultFor: string
{
    case Invoice = 'invoice';
    case Subscription = 'subscription';
}
