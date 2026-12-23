<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PortalCustomerUpdateAllowedUpdates;

final class PortalCustomerUpdate extends DTO
{
    #[Required]
    public PortalCustomerUpdateAllowedUpdates $allowed_updates;

    #[Required]
    public bool $enabled;
}
