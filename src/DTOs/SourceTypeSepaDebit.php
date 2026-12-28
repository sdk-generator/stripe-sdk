<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeSepaDebit extends DTO
{
    public ?string $bank_code;

    public ?string $branch_code;

    public ?string $country;

    public ?string $fingerprint;

    public ?string $last4;

    public ?string $mandate_reference;

    public ?string $mandate_url;
}
