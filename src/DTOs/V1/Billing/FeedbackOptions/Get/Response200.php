<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\FeedbackOptions\Get;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Billing\FeedbackOptionArray;

final class Response200 extends DTO
{
    #[Required]
    public FeedbackOptionArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
