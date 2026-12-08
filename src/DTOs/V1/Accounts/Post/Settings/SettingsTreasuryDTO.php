<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Settings;

/**
 * treasury_settings_specs
 */
final class SettingsTreasuryDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\Treasury\TosAcceptanceDTO $tos_acceptance;
}
