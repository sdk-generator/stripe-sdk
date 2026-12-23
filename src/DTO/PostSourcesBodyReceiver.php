<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RefundAttributesMethod;

final class PostSourcesBodyReceiver extends DTO
{
    #[Length(max: 5000)]
    public RefundAttributesMethod $refund_attributes_method;
}
