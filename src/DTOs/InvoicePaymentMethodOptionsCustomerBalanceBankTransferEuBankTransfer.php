<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Country;

final class InvoicePaymentMethodOptionsCustomerBalanceBankTransferEuBankTransfer extends DTO
{
    #[Required]
    public Country $country;
}
