<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostBillingPortalConfigurationsConfigurationBodyBusinessProfile extends DTO
{
    public string $headline;

    public string $privacy_policy_url;

    public string $terms_of_service_url;
}
