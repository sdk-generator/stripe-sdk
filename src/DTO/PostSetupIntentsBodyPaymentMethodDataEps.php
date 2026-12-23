<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Bank;

final class PostSetupIntentsBodyPaymentMethodDataEps extends DTO
{
    #[Length(max: 5000)]
    public Bank $bank;
}
