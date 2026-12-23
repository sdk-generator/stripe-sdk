<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetFileLinksQueryCreatedOption1;

final class GetFileLinksQuery extends QueryParams
{
    public int|GetFileLinksQueryCreatedOption1 $created;

    public string $ending_before;

    public StringMap $expand;

    public bool $expired;

    #[Length(max: 5000)]
    public string $file;

    public int $limit;

    public string $starting_after;
}
