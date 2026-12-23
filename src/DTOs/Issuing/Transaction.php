<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\{
    BalanceTransaction, IssuingAuthorizationMerchantData, IssuingTransactionAmountDetails,
    IssuingTransactionNetworkData, IssuingTransactionPurchaseDetails, IssuingTransactionTreasury
};
use \StripeSDK\Enums\Issuing\{TransactionType, TransactionWallet};

final class Transaction extends DTO
{
    #[Required]
    public int $amount;

    public ?IssuingTransactionAmountDetails $amount_details;

    public string|Authorization|null $authorization;

    public string|BalanceTransaction|null $balance_transaction;

    #[Required]
    public string|Card $card;

    public string|Cardholder|null $cardholder;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    public string|Dispute|null $dispute;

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

    public string|Token|null $token;

    public ?IssuingTransactionTreasury $treasury;

    #[Required]
    public TransactionType $type;

    public ?TransactionWallet $wallet;
}
