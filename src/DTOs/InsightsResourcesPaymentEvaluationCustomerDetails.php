<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class InsightsResourcesPaymentEvaluationCustomerDetails extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Length(max: 5000), NullableField]
    public ?string $email;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Length(max: 5000), NullableField]
    public ?string $phone;
}
