<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeAuBecsDebit extends DTO
{
    public ?string $bsb_number;

    public ?string $fingerprint;

    public ?string $last4;
}
