<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodySettingsSepaDebitPayments extends DTO
{
    public string $creditor_id;
}
