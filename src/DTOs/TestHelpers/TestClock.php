<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\TestHelpers;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\BillingClocksResourceStatusDetailsStatusDetails;
use \StripeSDK\Enums\TestHelpers\TestClockStatus;

final class TestClock extends DTO
{
    #[Required]
    public int $created;

    #[Required]
    public int $deletes_after;

    #[Required]
    public int $frozen_time;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Wire('object')]
    public const string OBJECT = 'test_helpers.test_clock';

    #[Required]
    public TestClockStatus $status;

    #[Required]
    public BillingClocksResourceStatusDetailsStatusDetails $status_details;
}
