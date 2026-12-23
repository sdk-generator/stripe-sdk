<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodySettingsSepaDebitPayments extends DTO
{
    public string $creditor_id;
}
