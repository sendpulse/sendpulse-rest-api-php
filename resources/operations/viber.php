<?php

declare(strict_types=1);

/**
 * Operation map fragment for "viber" — GENERATED, do not edit by hand.
 * Regenerate with the sdk-generator. 13 operations.
 *
 * @return array<string, array{method: string, path: string, params: array<string, string>}>
 */

return [
    'viber.campaigns.createViberCampaign' => [
        'method' => 'POST',
        'path'   => '/viber',
        'params' => [],
    ],
    'viber.campaigns.getViberAbTest' => [
        'method' => 'GET',
        'path'   => '/v2/viber-service/ab-tests/{id}',
        'params' => ['id' => 'int!'],
    ],
    'viber.campaigns.getViberAbTestByCampaign' => [
        'method' => 'GET',
        'path'   => '/v2/viber-service/ab-tests/by-task/{taskId}',
        'params' => ['taskId' => 'int!'],
    ],
    'viber.campaigns.getViberCampaignStats' => [
        'method' => 'GET',
        'path'   => '/viber/task/{id}',
        'params' => ['id' => 'int!'],
    ],
    'viber.campaigns.getViberCampaigns' => [
        'method' => 'GET',
        'path'   => '/viber/task',
        'params' => ['limit' => 'int', 'offset' => 'int', 'order_by' => 'string'],
    ],
    'viber.campaigns.getViberRecipients' => [
        'method' => 'GET',
        'path'   => '/viber/task/{id}/recipients',
        'params' => ['id' => 'int!'],
    ],
    'viber.campaigns.setViberAbTestWinner' => [
        'method' => 'POST',
        'path'   => '/v2/viber-service/ab-tests/{id}/winner',
        'params' => ['id' => 'int!'],
    ],
    'viber.compliance.addViberBlacklist' => [
        'method' => 'POST',
        'path'   => '/v2/viber-service/phone-exception',
        'params' => [],
    ],
    'viber.compliance.getViberBlacklist' => [
        'method' => 'GET',
        'path'   => '/v2/viber-service/phone-exception',
        'params' => ['limit' => 'int', 'offset' => 'int'],
    ],
    'viber.compliance.removeViberBlacklist' => [
        'method' => 'DELETE',
        'path'   => '/v2/viber-service/phone-exception',
        'params' => [],
    ],
    'viber.configuration.getViberSenderProfile' => [
        'method' => 'GET',
        'path'   => '/viber/senders/{id}',
        'params' => ['id' => 'int!'],
    ],
    'viber.configuration.getViberSenders' => [
        'method' => 'GET',
        'path'   => '/viber/senders',
        'params' => ['limit' => 'int', 'offset' => 'int'],
    ],
    'viber.configuration.getViberTemplates' => [
        'method' => 'GET',
        'path'   => '/v2/viber-service/user-templates/list',
        'params' => ['sender_id' => 'int'],
    ],
];
