<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Duplicate;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    public string $additional_documentation;

    public string $card_statement;

    public string $cash_receipt;

    public string $check_image;

    public string $explanation;

    #[Length(max: 5000)]
    public string $original_transaction;
}
