<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\ByPrice;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;

final class Post extends DTO
{
    public bool $active;

    public string|stdClass $currency_options;

    public StringMap $expand;

    #[Length(max: 200)]
    public string $lookup_key;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $nickname;

    public CurrencyOptionTaxBehavior $tax_behavior;

    public bool $transfer_lookup_key;
}
