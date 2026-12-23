<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Country;

final class PaymentMethodOptionsCustomerBalanceEuBankAccount extends DTO
{
    #[Required]
    public Country $country;
}
