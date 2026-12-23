<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CustomerTaxProvider: string
{
    case Anrok = 'anrok';
    case Avalara = 'avalara';
    case Sphere = 'sphere';
    case Stripe = 'stripe';
}
