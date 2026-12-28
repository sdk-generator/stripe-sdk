<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    ThreeDSecureStandaloneResourceOutcomeDetailsAresTransStatus,
    ThreeDSecureStandaloneResourceOutcomeDetailsProtocolVersion,
    ThreeDSecureStandaloneResourceOutcomeDetailsRequestorChallengeIndicator,
    ThreeDSecureStandaloneResourceOutcomeDetailsRreqTransStatus
};

final class ThreeDSecureStandaloneResourceOutcomeDetails extends DTO
{
    #[Length(max: 5000)]
    public string $acs_transaction_id;

    #[Length(max: 5000)]
    public string $ares;

    public ThreeDSecureStandaloneResourceOutcomeDetailsAresTransStatus $ares_trans_status;

    #[Length(max: 5000)]
    public string $cryptogram;

    #[Length(max: 5000)]
    public string $ds_transaction_id;

    #[Length(max: 5000)]
    public string $eci;

    public ThreeDSecureStandaloneResourceNetworkDetails $network_details;

    #[Required]
    public ThreeDSecureStandaloneResourceOutcomeDetailsProtocolVersion $protocol_version;

    public ThreeDSecureStandaloneResourceOutcomeDetailsRequestorChallengeIndicator $requestor_challenge_indicator;

    #[Length(max: 5000)]
    public string $rreq;

    public ThreeDSecureStandaloneResourceOutcomeDetailsRreqTransStatus $rreq_trans_status;

    #[Required, Length(max: 5000)]
    public string $three_ds_server_transaction_id;
}
