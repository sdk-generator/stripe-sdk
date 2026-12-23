<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConnectEmbeddedInstantPayoutsPromotionConfig extends DTO
{
    #[Required]
    public bool $enabled;

    #[Required]
    public ConnectEmbeddedInstantPayoutsPromotionFeatures $features;
}
