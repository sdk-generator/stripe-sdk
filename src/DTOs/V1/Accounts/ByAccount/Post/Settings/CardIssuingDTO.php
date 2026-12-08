<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

/**
 * card_issuing_settings_specs
 */
final class CardIssuingDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\CardIssuing\TosAcceptanceDTO $tos_acceptance;
}
