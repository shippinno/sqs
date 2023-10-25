<?php

namespace Enqueue\Sqs\Tests;

use Aws\Sqs\SqsClient;
use Enqueue\Sqs\SqsConnectionFactory;
use Enqueue\Sqs\SqsContext;
use Enqueue\Test\ClassExtensionTrait;
use Interop\Queue\ConnectionFactory;

class SqsConnectionFactoryTest extends \PHPUnit\Framework\TestCase
{
    use ClassExtensionTrait;

    public function testShouldImplementConnectionFactoryInterface()
    {
        $this->assertClassImplements(ConnectionFactory::class, SqsConnectionFactory::class);
    }

    public function testCouldBeConstructedWithEmptyConfiguration()
    {
        $factory = new SqsConnectionFactory([]);

        $this->assertEquals([
            'lazy' => true,
            'key' => null,
            'secret' => null,
            'token' => null,
            'region' => null,
            'retries' => 3,
            'version' => '2012-11-05',
            'endpoint' => null,
        ], $factory->config);
    }

    public function testCouldBeConstructedWithCustomConfiguration()
    {
        $factory = new SqsConnectionFactory(['key' => 'theKey']);

        $this->assertEquals([
            'lazy' => true,
            'key' => 'theKey',
            'secret' => null,
            'token' => null,
            'region' => null,
            'retries' => 3,
            'version' => '2012-11-05',
            'endpoint' => null,
        ], $factory->config);
    }

    public function testCouldBeConstructedWithClient()
    {
        $client = $this->createMock(SqsClient::class);

        $factory = new SqsConnectionFactory($client);

        $context = $factory->createContext();

        $this->assertInstanceOf(SqsContext::class, $context);
        $this->assertSame($client, $context->getClient());
    }

    public function testShouldCreateLazyContext()
    {
        $client = $this->createMock(SqsClient::class);

        $factory = new SqsConnectionFactory(['lazy' => true]);

        $context = $factory->createContext();

        $this->assertInstanceOf(SqsContext::class, $context);

        $this->assertInstanceOf(SqsClient::class, $client);
        // $this->assertAttributeInstanceOf(\Closure::class, 'inputClient', $client);
    }
}
