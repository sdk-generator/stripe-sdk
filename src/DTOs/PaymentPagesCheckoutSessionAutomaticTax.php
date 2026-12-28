<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AutomaticTaxStatus;

final class PaymentPagesCheckoutSessionAutomaticTax extends DTO
{
    #[Required]
    public bool $enabled;

    public ?ConnectAccountReference $liability;

    #[Length(max: 5000), NullableField]
    public ?string $provider;

    public ?AutomaticTaxStatus $status;
}
