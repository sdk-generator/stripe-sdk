<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetThreeDSecureAuthenticationsQueryCreatedOption1;
use \StripeSDK\Enums\Status43;

final class GetThreeDSecureAuthenticationsQuery extends QueryParams
{
    public int|GetThreeDSecureAuthenticationsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status43 $status;
}
