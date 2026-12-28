<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\DeletedTestHelpers;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class TestClock extends DTO
{
    #[Wire('deleted')]
    public const bool DELETED = true;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'test_helpers.test_clock';
}
