<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class PaymentMethodCardPresentNetworks extends DTO
{
    #[Required]
    public Strings $available;

    #[Length(max: 5000), NullableField]
    public ?string $preferred;
}
