<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\Inputs\Item;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CustomText extends DTO
{
    #[Length(max: 500)]
    public string $description;

    #[Length(max: 14)]
    public string $skip_button;

    #[Length(max: 30)]
    public string $submit_button;

    #[Required, Length(max: 40)]
    public string $title;
}
