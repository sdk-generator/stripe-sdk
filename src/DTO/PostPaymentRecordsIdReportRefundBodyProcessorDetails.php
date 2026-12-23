<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostPaymentRecordsIdReportRefundBodyProcessorDetails extends DTO
{
    public PostPaymentRecordsIdReportRefundBodyProcessorDetailsCustom $custom;

    #[Wire('type')]
    public const string TYPE = 'custom';
}
