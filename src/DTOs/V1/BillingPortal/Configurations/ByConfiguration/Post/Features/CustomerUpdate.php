<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingPortalConfigurationsConfigurationBodyFeaturesCustomerUpdateAllowedUpdates;

final class CustomerUpdate extends DTO
{
    public PostBillingPortalConfigurationsConfigurationBodyFeaturesCustomerUpdateAllowedUpdates|string $allowed_updates;

    public bool $enabled;
}
