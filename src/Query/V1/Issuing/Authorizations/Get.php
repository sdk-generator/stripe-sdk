<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Issuing\Authorizations;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\Authorizations\Get\Query\Created\Option1;
use \StripeSDK\Enums\AuthorizationStatus;

final class Get extends QueryParams
{
    #[Length(max: 5000)]
    public string $card;

    #[Length(max: 5000)]
    public string $cardholder;

    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public AuthorizationStatus $status;
}
