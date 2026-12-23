<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RefundNextAction extends DTO
{
    public RefundNextActionDisplayDetails $display_details;

    #[Required, Length(max: 5000)]
    public string $type;
}
