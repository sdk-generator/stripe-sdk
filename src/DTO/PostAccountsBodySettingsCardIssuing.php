<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodySettingsCardIssuing extends DTO
{
    public PostAccountsBodySettingsCardIssuingTosAcceptance $tos_acceptance;
}
