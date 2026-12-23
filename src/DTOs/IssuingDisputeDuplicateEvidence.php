<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingDisputeDuplicateEvidence extends DTO
{
    public string|File|null $additional_documentation;

    public string|File|null $card_statement;

    public string|File|null $cash_receipt;

    public string|File|null $check_image;

    #[Length(max: 5000), NullableField]
    public ?string $explanation;

    #[Length(max: 5000), NullableField]
    public ?string $original_transaction;
}
