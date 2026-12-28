<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class AccountPaymentsSettings extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor_kana;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor_kanji;
}
