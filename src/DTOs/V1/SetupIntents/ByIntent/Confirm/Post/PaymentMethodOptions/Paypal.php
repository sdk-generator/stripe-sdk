<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Paypal extends DTO
{
    #[Length(max: 5000)]
    public string $billing_agreement_id;
}
