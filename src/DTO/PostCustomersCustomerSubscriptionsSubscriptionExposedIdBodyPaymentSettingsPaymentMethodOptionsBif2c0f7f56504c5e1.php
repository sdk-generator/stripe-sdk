<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RegistrationType2;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsBif2c0f7f56504c5e1 extends DTO
{
    public string|PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsBi614f1a510b0c431a $registered_address;

    #[Length(max: 5000)]
    public string $registered_name;

    #[Length(max: 5000)]
    public string $registration_number;

    public RegistrationType2 $registration_type;

    #[Length(max: 5000)]
    public string $vat;
}
