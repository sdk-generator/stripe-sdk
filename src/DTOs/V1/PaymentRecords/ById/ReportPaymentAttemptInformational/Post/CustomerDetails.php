<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CustomerDetails extends DTO
{
    #[Length(max: 5000)]
    public string $customer;

    public string $email;

    #[Length(max: 5000)]
    public string $name;

    public string $phone;
}
