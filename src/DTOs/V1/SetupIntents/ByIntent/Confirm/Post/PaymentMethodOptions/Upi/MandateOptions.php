<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Upi;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmountType;

final class MandateOptions extends DTO
{
    public int $amount;

    public AmountType $amount_type;

    #[Length(max: 20)]
    public string $description;

    public int $end_date;
}
