<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class AccountCardPaymentsSettings extends DTO
{
    public AccountDeclineChargeOn $decline_on;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor_prefix;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor_prefix_kana;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor_prefix_kanji;
}
