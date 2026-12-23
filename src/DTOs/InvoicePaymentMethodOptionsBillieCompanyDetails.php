<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RegistrationType;

final class InvoicePaymentMethodOptionsBillieCompanyDetails extends DTO
{
    public InvoicePaymentMethodOptionsBillieCompanyDetailsRegisteredAddress $registered_address;

    #[Length(max: 5000), NullableField]
    public ?string $registered_name;

    #[Length(max: 5000), NullableField]
    public ?string $registration_number;

    public RegistrationType $registration_type;

    #[Length(max: 5000), NullableField]
    public ?string $vat;
}
