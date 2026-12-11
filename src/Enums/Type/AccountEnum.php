<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The Stripe account type. Can be `standard`, `express`, `custom`, or `none`.
 *
 * Used by:
 * - account.Type
 */
enum AccountEnum: string
{
    case Custom = 'custom';
    case Express = 'express';
    case None = 'none';
    case Standard = 'standard';
}
