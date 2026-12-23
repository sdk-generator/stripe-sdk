<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingPortalConfigurationsBody extends DTO
{
    public PostBillingPortalConfigurationsBodyBusinessProfile $business_profile;

    public string $default_return_url;

    public StringMap $expand;

    #[Required]
    public PostBillingPortalConfigurationsBodyFeatures $features;

    public PostBillingPortalConfigurationsBodyLoginPage $login_page;

    public StringMap $metadata;

    public string $name;
}
