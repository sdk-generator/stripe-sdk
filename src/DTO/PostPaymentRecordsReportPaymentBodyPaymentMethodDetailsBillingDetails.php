<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostPaymentRecordsReportPaymentBodyPaymentMethodDetailsBillingDetails extends DTO
{
    public PostPaymentRecordsReportPaymentBodyPaymentMethodDetailsBillingDetailsAddress $address;

    public string $email;

    #[Length(max: 5000)]
    public string $name;

    public string $phone;
}
