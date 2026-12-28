<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountUnificationAccountControllerRequirementCollection: string
{
    case Application = 'application';
    case Stripe = 'stripe';
}
