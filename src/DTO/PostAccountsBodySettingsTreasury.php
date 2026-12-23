<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodySettingsTreasury extends DTO
{
    public PostAccountsBodySettingsTreasuryTosAcceptance $tos_acceptance;
}
