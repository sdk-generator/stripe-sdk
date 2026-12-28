<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeAchDebit extends DTO
{
    public ?string $bank_name;

    public ?string $country;

    public ?string $fingerprint;

    public ?string $last4;

    public ?string $routing_number;

    public ?string $type;
}
