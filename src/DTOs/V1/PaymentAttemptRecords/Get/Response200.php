<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentAttemptRecords\Get;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentAttemptRecordArray;

final class Response200 extends DTO
{
    #[Required]
    public PaymentAttemptRecordArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
