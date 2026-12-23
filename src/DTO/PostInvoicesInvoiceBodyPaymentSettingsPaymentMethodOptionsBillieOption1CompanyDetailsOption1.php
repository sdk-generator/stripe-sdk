<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RegistrationType2;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsBillieOption1CompanyDetailsOption1 extends DTO
{
    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsBillieOption1CompanyDetailsOption1Regie08c1bb2d87421c7 $registered_address;

    #[Length(max: 5000)]
    public string $registered_name;

    #[Length(max: 5000)]
    public string $registration_number;

    public RegistrationType2 $registration_type;

    #[Length(max: 5000)]
    public string $vat;
}
