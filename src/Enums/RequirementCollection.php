<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RequirementCollection: string
{
    case Application = 'application';
    case Stripe = 'stripe';
}
