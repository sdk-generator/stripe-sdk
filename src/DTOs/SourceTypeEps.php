<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeEps extends DTO
{
    public ?string $reference;

    public ?string $statement_descriptor;
}
