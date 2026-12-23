<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostPaymentRecordsReportPaymentBodyCustomerDetails extends DTO
{
    #[Length(max: 5000)]
    public string $customer;

    public string $email;

    #[Length(max: 5000)]
    public string $name;

    public string $phone;
}
