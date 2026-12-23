<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\MandateData\Option1;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\MandateData\Option1\CustomerAcceptance\Online;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\MandateData\Option1\CustomerAcceptanceType;

final class CustomerAcceptance extends DTO
{
    public int $accepted_at;

    public stdClass $offline;

    public Online $online;

    #[Required, Length(max: 5000)]
    public CustomerAcceptanceType $type;
}
