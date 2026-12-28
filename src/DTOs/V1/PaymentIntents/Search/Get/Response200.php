<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Search\Get;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentIntentArray;

final class Response200 extends DTO
{
    #[Required]
    public PaymentIntentArray $data;

    #[Required]
    public bool $has_more;

    #[Length(max: 5000), NullableField]
    public ?string $next_page;

    #[Wire('object')]
    public const string OBJECT = 'search_result';

    public int $total_count;

    #[Required, Length(max: 5000)]
    public string $url;
}
