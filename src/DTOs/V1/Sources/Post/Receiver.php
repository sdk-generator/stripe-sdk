<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Sources\Post\ReceiverRefundAttributesMethod;

final class Receiver extends DTO
{
    #[Length(max: 5000)]
    public ReceiverRefundAttributesMethod $refund_attributes_method;
}
