<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post;

use \SDKRuntime\Models\DTO;

final class BusinessProfile extends DTO
{
    public string $headline;

    public string $privacy_policy_url;

    public string $terms_of_service_url;
}
