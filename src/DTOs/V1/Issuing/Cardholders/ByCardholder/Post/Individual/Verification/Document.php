<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Individual\Verification;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Document extends DTO
{
    #[Length(max: 5000)]
    public string $back;

    #[Length(max: 5000)]
    public string $front;
}
