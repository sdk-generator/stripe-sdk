<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;

final class DeletedBankAccount extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $currency;

    #[Wire('deleted')]
    public const bool DELETED = true;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'bank_account';
}
