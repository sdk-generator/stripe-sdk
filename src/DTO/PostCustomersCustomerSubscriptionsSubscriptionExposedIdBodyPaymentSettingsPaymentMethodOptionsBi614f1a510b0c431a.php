<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsBi614f1a510b0c431a extends DTO
{
    #[Length(max: 5000)]
    public string $city;

    #[Length(max: 5000)]
    public string $country;

    #[Length(max: 5000)]
    public string $line1;

    #[Length(max: 5000)]
    public string $line2;

    #[Length(max: 5000)]
    public string $postal_code;

    #[Length(max: 5000)]
    public string $state;
}
