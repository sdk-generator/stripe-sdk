<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeGiropay extends DTO
{
    public ?string $bank_code;

    public ?string $bank_name;

    public ?string $bic;

    public ?string $statement_descriptor;
}
