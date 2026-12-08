<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\Post;

/**
 * lifecycle_controls_param
 *
 * Rules that control the lifecycle of this card, such as automatic cancellation. Refer to our [documentation](/issuing/controls/lifecycle-controls) for more details.
 */
final class LifecycleControlsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cancel_after',
    ];

    public \StripeSDK\DTOs\V1\Issuing\Cards\Post\LifecycleControls\CancelAfterDTO $cancel_after;
}
