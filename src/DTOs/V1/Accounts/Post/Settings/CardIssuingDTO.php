<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Settings;

/**
 * card_issuing_settings_specs
 */
final class CardIssuingDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\CardIssuing\TosAcceptanceDTO $tos_acceptance;
}
