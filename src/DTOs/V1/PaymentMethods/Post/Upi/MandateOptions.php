<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post\Upi;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethods\Post\Upi\MandateOptionsAmountType;

final class MandateOptions extends DTO
{
    public int $amount;

    public MandateOptionsAmountType $amount_type;

    #[Length(max: 20)]
    public string $description;

    public int $end_date;
}
