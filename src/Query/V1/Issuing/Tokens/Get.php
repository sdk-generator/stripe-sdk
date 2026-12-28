<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Issuing\Tokens;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\Tokens\Get\Query\Created\Option1;
use \StripeSDK\Enums\TokenStatus;

final class Get extends QueryParams
{
    #[Required, Length(max: 5000)]
    public string $card;

    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public TokenStatus $status;
}
