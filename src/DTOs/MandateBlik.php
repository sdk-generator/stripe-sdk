<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class MandateBlik extends DTO
{
    public ?int $expires_at;

    #[Wire('type')]
    public const string TYPE = 'off_session';
}
