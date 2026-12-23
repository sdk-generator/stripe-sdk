<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Numeric extends DTO
{
    #[Length(max: 255)]
    public string $default_value;

    public int $maximum_length;

    public int $minimum_length;
}
