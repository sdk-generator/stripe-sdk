<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\PresentPaymentMethod\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Card extends DTO
{
    #[Length(max: 5000)]
    public string $cvc;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    #[Required, Length(max: 5000)]
    public string $number;
}
