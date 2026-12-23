<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostRadarPaymentEvaluationsBodyCustomerDetails extends DTO
{
    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public string $email;

    #[Length(max: 5000)]
    public string $name;

    public string $phone;
}
