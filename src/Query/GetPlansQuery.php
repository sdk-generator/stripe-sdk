<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetPlansQueryCreatedOption1;

final class GetPlansQuery extends QueryParams
{
    public bool $active;

    public int|GetPlansQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $product;

    #[Length(max: 5000)]
    public string $starting_after;
}
