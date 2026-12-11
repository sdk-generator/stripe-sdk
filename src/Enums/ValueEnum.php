<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The effective display preference value.
 *
 * Used by:
 * - payment_method_config_resource_display_preference.Value
 */
enum ValueEnum: string
{
    case Off = 'off';
    case On = 'on';
}
