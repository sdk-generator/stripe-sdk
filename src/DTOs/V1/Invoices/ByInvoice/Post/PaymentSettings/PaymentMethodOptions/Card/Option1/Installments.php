<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card\Option1\Installments\Plan\Option1;

final class Installments extends DTO
{
    public bool $enabled;

    public string|Option1 $plan;
}
