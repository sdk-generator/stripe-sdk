<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSourcesSourceBodyMandateAcceptanceOffline extends DTO
{
    #[Required]
    public string $contact_email;
}
