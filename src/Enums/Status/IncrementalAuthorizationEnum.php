<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Indicates whether or not the incremental authorization feature is supported.
 *
 * Used by:
 * - payment_flows_private_payment_methods_card_details_api_resource_enterprise_features_incremental_authorization_incremental_authorization.Status
 * - payment_flows_private_payment_methods_card_details_api_resource_enterprise_features_overcapture_overcapture.Status
 * - payment_flows_private_payment_methods_card_details_api_resource_multicapture.Status
 */
enum IncrementalAuthorizationEnum: string
{
    case Available = 'available';
    case Unavailable = 'unavailable';
}
