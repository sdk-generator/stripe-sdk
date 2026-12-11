<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of data share flow you requested for this 3DS Authentication.
 *
 * Used by:
 * - three_d_secure_standalone_resource_data_share_details.Type
 * - V1.ThreeDSecure.Authentications.Post.Flow_preference.Data_share.Type
 */
enum ShareDetailsEnum: string
{
    case DsSpecific = 'ds_specific';
    case EmvStandard = 'emv_standard';
}
