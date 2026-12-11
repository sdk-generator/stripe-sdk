<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of the 3RI Authentication.
 *
 * Used by:
 * - three_d_secure_standalone_resource_three_ri_details.Type
 * - V1.ThreeDSecure.Authentications.Post.Channel.Three_r_i.Type
 */
enum RiDetailsEnum: string
{
    case DelayedShipment = 'delayed_shipment';
    case OtherPayment = 'other_payment';
    case Recurring = 'recurring';
    case SplitShipment = 'split_shipment';
}
