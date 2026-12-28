<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TopupResourcePaymentMethodOptions extends DTO
{
    public ?TopupResourceUsBankAccount $us_bank_account;
}
