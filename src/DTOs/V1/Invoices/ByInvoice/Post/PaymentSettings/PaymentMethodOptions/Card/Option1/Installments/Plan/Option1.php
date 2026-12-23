<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card\Option1\Installments\Plan;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card\Option1\Installments\Plan\{
    Option1Interval, Option1Type
};

final class Option1 extends DTO
{
    public int $count;

    public Option1Interval $interval;

    #[Required]
    public Option1Type $type;
}
