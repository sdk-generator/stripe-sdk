<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportRefund\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportRefund\Post\ProcessorDetails\Custom;

final class ProcessorDetails extends DTO
{
    public Custom $custom;

    #[Wire('type')]
    public const string TYPE = 'custom';
}
