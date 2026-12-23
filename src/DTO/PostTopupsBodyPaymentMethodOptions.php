<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTopupsBodyPaymentMethodOptions extends DTO
{
    public PostTopupsBodyPaymentMethodOptionsUsBankAccount $us_bank_account;
}
