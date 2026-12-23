<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AresTransStatus, ProtocolVersion, RequestorChallengeIndicator, RreqTransStatus};

final class ThreeDSecureStandaloneResourceOutcomeDetails extends DTO
{
    #[Length(max: 5000)]
    public string $acs_transaction_id;

    #[Length(max: 5000)]
    public string $ares;

    public AresTransStatus $ares_trans_status;

    #[Length(max: 5000)]
    public string $cryptogram;

    #[Length(max: 5000)]
    public string $ds_transaction_id;

    #[Length(max: 5000)]
    public string $eci;

    public ThreeDSecureStandaloneResourceNetworkDetails $network_details;

    #[Required]
    public ProtocolVersion $protocol_version;

    public RequestorChallengeIndicator $requestor_challenge_indicator;

    #[Length(max: 5000)]
    public string $rreq;

    public RreqTransStatus $rreq_trans_status;

    #[Required, Length(max: 5000)]
    public string $three_ds_server_transaction_id;
}
