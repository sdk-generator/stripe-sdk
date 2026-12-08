<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post;

/**
 * business_profile_update_param
 *
 * The business information shown to customers in the portal.
 */
final class BusinessProfileDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\BusinessProfile\ProfileHeadlineDTO $headline;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\BusinessProfile\PolicyUrlDTO $privacy_policy_url;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\BusinessProfile\ServiceUrlDTO $terms_of_service_url;
}
