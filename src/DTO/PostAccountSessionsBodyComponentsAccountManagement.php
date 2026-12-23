<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostAccountSessionsBodyComponentsAccountManagement extends DTO
{
    #[Required]
    public bool $enabled;

    public PostAccountSessionsBodyComponentsAccountManagementFeatures $features;
}
