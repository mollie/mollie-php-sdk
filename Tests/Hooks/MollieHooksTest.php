<?php

declare(strict_types=1);

namespace Mollie\Api\Tests\Hooks;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\HandlerStack;
use Mollie\Api\Hooks\MollieHooks;
use Mollie\Api\SDKConfiguration;
use PHPUnit\Framework\TestCase;

class MollieHooksTest extends TestCase
{
    /**
     * Regression test for a bug where MollieHooks::wrapClientWithMiddleware()
     * pushed a new 'mollie-request-finalizer' middleware onto the
     * HandlerStack on every sdkInit() call without removing a previous one.
     * Reusing the same Guzzle client across multiple
     * Client::builder()->setClient($sharedClient) calls left stale
     * finalizers stacked, which leaked one SDK instance's global fields
     * (e.g. profileId, testmode) into another instance's request body.
     */
    public function test_sdk_init_does_not_stack_duplicate_finalizers_on_shared_client(): void
    {
        $sharedClient = new GuzzleClient();

        for ($i = 0; $i < 3; $i++) {
            $config = new SDKConfiguration();
            $config->defaultClient = $sharedClient;
            $config->client = $sharedClient;

            $config = (new MollieHooks())->sdkInit($config);

            $sharedClient = $config->defaultClient;
        }

        $handlerStack = $sharedClient->getConfig('handler');

        self::assertInstanceOf(HandlerStack::class, $handlerStack);
        self::assertSame(
            2,
            substr_count((string) $handlerStack, "Name: 'mollie-request-finalizer'"),
            'Reusing the same Guzzle client across multiple build() calls must leave exactly one finalizer on the shared HandlerStack '
            .'(HandlerStack::__toString() lists each entry twice, so 1 real entry = 2 matches).'
        );
    }
}
