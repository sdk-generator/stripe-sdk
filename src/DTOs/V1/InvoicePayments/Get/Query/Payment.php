<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\InvoicePayments\Get\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type109;

final class Payment extends DTO
{
    #[Length(max: 5000)]
    public string $payment_intent;

    #[Length(max: 5000)]
    public string $payment_record;

    #[Required]
    public Type109 $type;
}
