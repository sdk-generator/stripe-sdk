<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostTestHelpersConfirmationTokensBodyPaymentMethodDataAcssDebit extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account_number;

    #[Required, Length(max: 5000)]
    public string $institution_number;

    #[Required, Length(max: 5000)]
    public string $transit_number;
}
