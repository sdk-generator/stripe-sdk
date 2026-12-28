<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\InboundTransfers;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $origin_payment_method;

    #[Length(max: 10)]
    public string $statement_descriptor;
}
