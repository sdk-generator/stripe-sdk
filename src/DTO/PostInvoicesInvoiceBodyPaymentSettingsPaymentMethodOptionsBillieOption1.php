<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsBillieOption1 extends DTO
{
    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsBillieOption1CompanyDetailsOption1 $company_details;

    #[Length(max: 5000)]
    public string $reference;
}
