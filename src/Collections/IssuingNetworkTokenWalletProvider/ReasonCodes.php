<?php
declare(strict_types=1);

namespace StripeSDK\Collections\IssuingNetworkTokenWalletProvider;

use \StripeSDK\Enums\IssuingNetworkTokenWalletProviderReasonCodes;
use \TypedArray\TypedCollection;

final class ReasonCodes extends TypedCollection
{
    protected IssuingNetworkTokenWalletProviderReasonCodes $type;
}
