<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingPortalConfigurationsConfigurationBodyFeaturesCustomerUpdateAllowedUpdates;

final class PostBillingPortalConfigurationsConfigurationBodyFeaturesCustomerUpdate extends DTO
{
    public PostBillingPortalConfigurationsConfigurationBodyFeaturesCustomerUpdateAllowedUpdates|string $allowed_updates;

    public bool $enabled;
}
