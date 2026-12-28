<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportRefund;

use \stdClass;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportRefund\Post\{Amount, ProcessorDetails, Refunded};

final class Post extends DTO
{
    public Amount $amount;

    public StringMap $expand;

    public int $initiated_at;

    public string|stdClass $metadata;

    #[Wire('outcome')]
    public const string OUTCOME = 'refunded';

    #[Required]
    public ProcessorDetails $processor_details;

    public Refunded $refunded;
}
