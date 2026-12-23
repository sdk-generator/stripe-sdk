<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{Type39, WalletProvider};

final class IssuingTransaction extends DTO
{
    #[Required]
    public int $amount;

    public ?IssuingTransactionAmountDetails $amount_details;

    public string|IssuingAuthorization|null $authorization;

    public string|BalanceTransaction|null $balance_transaction;

    #[Required]
    public string|IssuingCard $card;

    public string|IssuingCardholder|null $cardholder;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    public string|IssuingDispute|null $dispute;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public int $merchant_amount;

    #[Required]
    public string $merchant_currency;

    #[Required]
    public IssuingAuthorizationMerchantData $merchant_data;

    #[Required]
    public StringMap $metadata;

    public ?IssuingTransactionNetworkData $network_data;

    #[Wire('object')]
    public const string OBJECT = 'issuing.transaction';

    public ?IssuingTransactionPurchaseDetails $purchase_details;

    public string|IssuingToken|null $token;

    public ?IssuingTransactionTreasury $treasury;

    #[Required]
    public Type39 $type;

    public ?WalletProvider $wallet;
}
