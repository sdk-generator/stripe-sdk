<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostClimateOrdersOrderBody extends DTO
{
    public string|PostClimateOrdersOrderBodyBeneficiaryOption1 $beneficiary;

    public StringMap $expand;

    public StringMap $metadata;
}
