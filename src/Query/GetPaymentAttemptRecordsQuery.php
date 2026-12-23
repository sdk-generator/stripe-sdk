<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class GetPaymentAttemptRecordsQuery extends QueryParams
{
    public StringMap $expand;

    public int $limit;

    #[Required, Length(max: 5000)]
    public string $payment_record;

    #[Length(max: 5000)]
    public string $starting_after;
}
