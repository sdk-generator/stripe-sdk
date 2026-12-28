<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicePaymentMethodOptionsBillieCompanyDetailsRegistrationType;

final class SubscriptionPaymentMethodOptionsBillieCompanyDetails extends DTO
{
    public SubscriptionPaymentMethodOptionsBillieCompanyDetailsRegisteredAddress $registered_address;

    #[Length(max: 5000), NullableField]
    public ?string $registered_name;

    #[Length(max: 5000), NullableField]
    public ?string $registration_number;

    public InvoicePaymentMethodOptionsBillieCompanyDetailsRegistrationType $registration_type;

    #[Length(max: 5000), NullableField]
    public ?string $vat;
}
