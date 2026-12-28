<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Billie;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Billie\Option1\CompanyDetails\Option1 as CompanyDetailsOption1;

final class Option1 extends DTO
{
    public string|CompanyDetailsOption1 $company_details;
}
