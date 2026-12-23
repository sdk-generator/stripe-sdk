<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsCustomerBalanceEuBankAccountCountry;

final class PaymentMethodOptionsCustomerBalanceEuBankAccount extends DTO
{
    #[Required]
    public PaymentMethodOptionsCustomerBalanceEuBankAccountCountry $country;
}
