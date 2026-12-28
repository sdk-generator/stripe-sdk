<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post;

use \SDKRuntime\Models\DTO;

final class ProvidedDetails extends DTO
{
    public string $email;

    public string $phone;
}
