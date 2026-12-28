<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\EarlyFraudWarnings\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Radar\EarlyFraudWarningArray;

final class Response200 extends DTO
{
    #[Required]
    public EarlyFraudWarningArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/radar/early_fraud_warnings'), Length(max: 5000)]
    public string $url;
}
