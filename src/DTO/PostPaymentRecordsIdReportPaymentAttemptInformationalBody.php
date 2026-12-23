<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPaymentRecordsIdReportPaymentAttemptInformationalBody extends DTO
{
    public PostPaymentRecordsIdReportPaymentAttemptInformationalBodyCustomerDetails $customer_details;

    public string $description;

    public StringMap $expand;

    public string|stdClass $metadata;

    public string|PostPaymentRecordsIdReportPaymentAttemptInformationalBodyShippingDetailsOption1 $shipping_details;
}
