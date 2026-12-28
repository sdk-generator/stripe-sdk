<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\CustomerUpdate\AllowedUpdates;

final class CustomerUpdate extends DTO
{
    public AllowedUpdates|string $allowed_updates;

    public bool $enabled;
}
