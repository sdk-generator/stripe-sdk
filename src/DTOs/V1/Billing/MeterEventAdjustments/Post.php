<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\MeterEventAdjustments;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Billing\MeterEventAdjustments\Post\Cancel;

final class Post extends DTO
{
    public Cancel $cancel;

    #[Required, Length(max: 100)]
    public string $event_name;

    public StringMap $expand;

    #[Wire('type')]
    public const string TYPE = 'cancel';
}
