<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostIdentityVerificationSessionsBodyProvidedDetails extends DTO
{
    public string $email;

    public string $phone;
}
