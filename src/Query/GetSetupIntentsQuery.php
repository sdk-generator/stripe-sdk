<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetSetupIntentsQueryCreatedOption1;

final class GetSetupIntentsQuery extends QueryParams
{
    public bool $attach_to_self;

    public int|GetSetupIntentsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 5000)]
    public string $starting_after;
}
