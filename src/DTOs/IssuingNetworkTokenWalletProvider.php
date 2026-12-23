<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IssuingNetworkTokenWalletProviderReasonCodes;
use \StripeSDK\Enums\{
    IssuingNetworkTokenWalletProviderCardNumberSource, IssuingNetworkTokenWalletProviderSuggestedDecision
};

final class IssuingNetworkTokenWalletProvider extends DTO
{
    #[Length(max: 5000)]
    public string $account_id;

    public int $account_trust_score;

    public IssuingNetworkTokenWalletProviderCardNumberSource $card_number_source;

    public IssuingNetworkTokenAddress $cardholder_address;

    #[Length(max: 5000)]
    public string $cardholder_name;

    public int $device_trust_score;

    #[Length(max: 5000)]
    public string $hashed_account_email_address;

    public IssuingNetworkTokenWalletProviderReasonCodes $reason_codes;

    public IssuingNetworkTokenWalletProviderSuggestedDecision $suggested_decision;

    #[Length(max: 5000)]
    public string $suggested_decision_version;
}
