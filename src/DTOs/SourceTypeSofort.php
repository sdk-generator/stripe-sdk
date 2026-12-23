<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeSofort extends DTO
{
    public ?string $bank_code;

    public ?string $bank_name;

    public ?string $bic;

    public ?string $country;

    public ?string $iban_last4;

    public ?string $preferred_language;

    public ?string $statement_descriptor;
}
