<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostPaymentRecordsReportPaymentBodyShippingDetails extends DTO
{
    public PostPaymentRecordsReportPaymentBodyShippingDetailsAddress $address;

    #[Length(max: 5000)]
    public string $name;

    public string $phone;
}
