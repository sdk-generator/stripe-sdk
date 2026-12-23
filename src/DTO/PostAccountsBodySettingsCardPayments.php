<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsBodySettingsCardPayments extends DTO
{
    public PostAccountsBodySettingsCardPaymentsDeclineOn $decline_on;

    #[Length(max: 10)]
    public string $statement_descriptor_prefix;

    public string $statement_descriptor_prefix_kana;

    public string $statement_descriptor_prefix_kanji;
}
