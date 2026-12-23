<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostIssuingDisputesBody extends DTO
{
    public int $amount;

    public PostIssuingDisputesBodyEvidence $evidence;

    public StringMap $expand;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $transaction;

    public PostIssuingDisputesBodyTreasury $treasury;
}
