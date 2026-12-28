<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LoginPage extends DTO
{
    #[Required]
    public bool $enabled;
}
