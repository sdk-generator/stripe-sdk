<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingPortalConfigurationsBodyFeaturesCustomerUpdateAllowedUpdates;

final class CustomerUpdate extends DTO
{
    public PostBillingPortalConfigurationsBodyFeaturesCustomerUpdateAllowedUpdates|string $allowed_updates;

    #[Required]
    public bool $enabled;
}
