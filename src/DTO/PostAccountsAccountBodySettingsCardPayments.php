<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodySettingsCardPayments extends DTO
{
    public PostAccountsAccountBodySettingsCardPaymentsDeclineOn $decline_on;

    #[Length(max: 10)]
    public string $statement_descriptor_prefix;

    public string $statement_descriptor_prefix_kana;

    public string $statement_descriptor_prefix_kanji;
}
