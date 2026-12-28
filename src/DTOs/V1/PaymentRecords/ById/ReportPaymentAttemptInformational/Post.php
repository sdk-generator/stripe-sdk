<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\CustomerDetails;
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\ShippingDetails\Option1;

final class Post extends DTO
{
    public CustomerDetails $customer_details;

    public string $description;

    public StringMap $expand;

    public string|stdClass $metadata;

    public string|Option1 $shipping_details;
}
