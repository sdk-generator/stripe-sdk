<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingPortalConfigurationsBodyFeaturesCustomerUpdateAllowedUpdates;

final class PostBillingPortalConfigurationsBodyFeaturesCustomerUpdate extends DTO
{
    public PostBillingPortalConfigurationsBodyFeaturesCustomerUpdateAllowedUpdates|string $allowed_updates;

    #[Required]
    public bool $enabled;
}
