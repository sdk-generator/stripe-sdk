<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPaymentRecordsIdReportRefundBody extends DTO
{
    public PostPaymentRecordsIdReportRefundBodyAmount $amount;

    public StringMap $expand;

    public int $initiated_at;

    public string|stdClass $metadata;

    #[Wire('outcome')]
    public const string OUTCOME = 'refunded';

    #[Required]
    public PostPaymentRecordsIdReportRefundBodyProcessorDetails $processor_details;

    public PostPaymentRecordsIdReportRefundBodyRefunded $refunded;
}
