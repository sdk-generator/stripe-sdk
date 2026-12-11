<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Whether this personalization design can be used to create cards.
 *
 * Used by:
 * - issuing.personalization_design.Status
 * - V1.Issuing.PersonalizationDesigns.Get.Query.Status
 */
enum PersonalizationDesignEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Rejected = 'rejected';
    case Review = 'review';
}
