<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostIdentityVerificationSessionsBodyOptions extends DTO
{
    public string|PostIdentityVerificationSessionsBodyOptionsDocumentOption1 $document;
}
