<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetailsReceiptItem extends DTO
{
    #[Length(max: 26)]
    public string $description;

    public string $quantity;

    public int $total;

    public int $unit_cost;
}
