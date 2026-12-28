<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post\Mandate\Acceptance;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Offline extends DTO
{
    #[Required]
    public string $contact_email;
}
