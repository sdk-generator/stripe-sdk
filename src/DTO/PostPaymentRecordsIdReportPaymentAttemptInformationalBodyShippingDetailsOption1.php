<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostPaymentRecordsIdReportPaymentAttemptInformationalBodyShippingDetailsOption1 extends DTO
{
    public PostPaymentRecordsIdReportPaymentAttemptInformationalBodyShippingDetailsOption1Address $address;

    #[Length(max: 5000)]
    public string $name;

    public string $phone;
}
