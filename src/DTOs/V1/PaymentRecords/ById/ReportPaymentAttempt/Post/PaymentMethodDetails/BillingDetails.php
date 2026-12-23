<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\PaymentMethodDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\PaymentMethodDetails\BillingDetails\Address;

final class BillingDetails extends DTO
{
    public Address $address;

    public string $email;

    #[Length(max: 5000)]
    public string $name;

    public string $phone;
}
