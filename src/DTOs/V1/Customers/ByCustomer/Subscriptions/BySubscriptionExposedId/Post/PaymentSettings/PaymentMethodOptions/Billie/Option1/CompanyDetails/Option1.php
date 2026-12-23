<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Billie\Option1\CompanyDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Billie\Option1\CompanyDetails\Option1\RegisteredAddress\Option1 as Option12;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Billie\Option1\CompanyDetails\Option1RegistrationType;

final class Option1 extends DTO
{
    public string|Option12 $registered_address;

    #[Length(max: 5000)]
    public string $registered_name;

    #[Length(max: 5000)]
    public string $registration_number;

    public Option1RegistrationType $registration_type;

    #[Length(max: 5000)]
    public string $vat;
}
