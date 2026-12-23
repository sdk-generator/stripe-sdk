<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentLinksResourceCustomFieldsNumeric extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $default_value;

    public ?int $maximum_length;

    public ?int $minimum_length;
}
