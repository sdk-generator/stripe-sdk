<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post\Options\Document;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostIdentityVerificationSessionsSessionBodyOptionsDocumentOption1AllowedTypes;

final class Option1 extends DTO
{
    public PostIdentityVerificationSessionsSessionBodyOptionsDocumentOption1AllowedTypes $allowed_types;

    public bool $require_id_number;

    public bool $require_live_capture;

    public bool $require_matching_selfie;
}
