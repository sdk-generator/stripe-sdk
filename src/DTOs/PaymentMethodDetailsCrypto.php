<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Network6, TokenCurrency};

final class PaymentMethodDetailsCrypto extends DTO
{
    #[Length(max: 5000)]
    public string $buyer_address;

    public Network6 $network;

    public TokenCurrency $token_currency;

    #[Length(max: 5000)]
    public string $transaction_hash;
}
