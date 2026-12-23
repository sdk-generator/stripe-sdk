<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeIdeal extends DTO
{
    public ?string $bank;

    public ?string $bic;

    public ?string $iban_last4;

    public ?string $statement_descriptor;
}
