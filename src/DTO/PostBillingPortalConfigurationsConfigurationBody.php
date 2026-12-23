<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingPortalConfigurationsConfigurationBody extends DTO
{
    public bool $active;

    public PostBillingPortalConfigurationsConfigurationBodyBusinessProfile $business_profile;

    public string $default_return_url;

    public StringMap $expand;

    public PostBillingPortalConfigurationsConfigurationBodyFeatures $features;

    public PostBillingPortalConfigurationsConfigurationBodyLoginPage $login_page;

    public string|stdClass $metadata;

    public string $name;
}
