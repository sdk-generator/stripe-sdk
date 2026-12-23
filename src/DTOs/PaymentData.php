<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PaymentData extends DTO
{
    #[Length(max: 5000)]
    public string $description;

    public StringMap $metadata;
}
