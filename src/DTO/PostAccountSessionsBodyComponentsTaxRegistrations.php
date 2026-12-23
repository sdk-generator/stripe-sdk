<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostAccountSessionsBodyComponentsTaxRegistrations extends DTO
{
    #[Required]
    public bool $enabled;

    public stdClass $features;
}
