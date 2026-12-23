<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card\Option1\Installments;
use \StripeSDK\Enums\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card\Option1RequestThreeDSecure;

final class Option1 extends DTO
{
    public Installments $installments;

    public Option1RequestThreeDSecure $request_three_d_secure;
}
