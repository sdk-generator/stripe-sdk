<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PortalCustomerUpdate\AllowedUpdates;

final class PortalCustomerUpdate extends DTO
{
    #[Required]
    public AllowedUpdates $allowed_updates;

    #[Required]
    public bool $enabled;
}
