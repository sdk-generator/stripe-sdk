<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GelatoSessionDocumentOptions\AllowedTypes;

final class GelatoSessionDocumentOptions extends DTO
{
    public AllowedTypes $allowed_types;

    public bool $require_id_number;

    public bool $require_live_capture;

    public bool $require_matching_selfie;
}
