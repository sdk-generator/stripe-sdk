<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Payments extends DTO
{
    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_kana;

    #[Length(max: 22)]
    public string $statement_descriptor_kanji;
}
