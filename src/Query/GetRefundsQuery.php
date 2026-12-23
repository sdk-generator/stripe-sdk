<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetRefundsQueryCreatedOption1;

final class GetRefundsQuery extends QueryParams
{
    public string $charge;

    public int|GetRefundsQueryCreatedOption1 $created;

    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $payment_intent;

    public string $starting_after;
}
