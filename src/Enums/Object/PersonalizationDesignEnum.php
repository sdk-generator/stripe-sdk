<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - issuing.personalization_design.Object
 */
enum PersonalizationDesignEnum: string
{
    case IssuingpersonalizationDesign = 'issuing.personalization_design';
}
