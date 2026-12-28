<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Verification;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Document extends DTO
{
    #[Length(max: 500)]
    public string $back;

    #[Length(max: 500)]
    public string $front;
}
