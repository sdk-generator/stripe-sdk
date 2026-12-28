<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\CardPayments\DeclineOn;

final class CardPayments extends DTO
{
    public DeclineOn $decline_on;

    #[Length(max: 10)]
    public string $statement_descriptor_prefix;

    public string $statement_descriptor_prefix_kana;

    public string $statement_descriptor_prefix_kanji;
}
