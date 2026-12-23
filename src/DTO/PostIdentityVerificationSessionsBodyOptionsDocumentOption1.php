<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostIdentityVerificationSessionsBodyOptionsDocumentOption1AllowedTypes;

final class PostIdentityVerificationSessionsBodyOptionsDocumentOption1 extends DTO
{
    public PostIdentityVerificationSessionsBodyOptionsDocumentOption1AllowedTypes $allowed_types;

    public bool $require_id_number;

    public bool $require_live_capture;

    public bool $require_matching_selfie;
}
