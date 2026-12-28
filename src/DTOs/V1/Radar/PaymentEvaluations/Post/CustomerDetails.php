<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CustomerDetails extends DTO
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
