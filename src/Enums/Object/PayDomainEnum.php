<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - apple_pay_domain.Object
 * - deleted_apple_pay_domain.Object
 */
enum PayDomainEnum: string
{
    case ApplePayDomain = 'apple_pay_domain';
}
