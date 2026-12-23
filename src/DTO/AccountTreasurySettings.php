<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class AccountTreasurySettings extends DTO
{
    public AccountTermsOfService $tos_acceptance;
}
