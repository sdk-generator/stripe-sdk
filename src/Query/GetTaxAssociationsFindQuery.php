<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class GetTaxAssociationsFindQuery extends QueryParams
{
    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $payment_intent;
}
