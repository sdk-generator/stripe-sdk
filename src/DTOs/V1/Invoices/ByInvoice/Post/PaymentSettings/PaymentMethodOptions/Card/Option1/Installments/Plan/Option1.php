<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card\Option1\Installments\Plan;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Interval3, Type54};

final class Option1 extends DTO
{
    public int $count;

    public Interval3 $interval;

    #[Required]
    public Type54 $type;
}
