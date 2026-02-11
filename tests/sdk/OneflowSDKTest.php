<?php

declare(strict_types=1);


require_once __DIR__ . '/OneflowSDKStub.php';

use PHPUnit\Framework\TestCase;

final class OneflowSDKTest extends TestCase
{

    public function testCanCreateSdkInstance()
	{
        $client = new OneflowSDK(
            'http://localhost:3000/api',
            'token',
            'secret'
        );

        $this->assertNotEmpty($client);
    }

    public function testFailToCreateSdkInstanceWithoutParameters()
	{
        $this->expectException(Exception::class);
        $client = new OneflowSDK('', '', '');
    }

    public function testCanCreateSdkInstanceWithCustomRetry()
	{       
        $client = new OneflowSDK(
            'http://localhost:3000/api',
            'token',
            'secret',
            (object)['retries' => 1, 'retryDelay' => function(){}, 'retryCondition' => function(){}]
        );

        $this->assertNotEmpty($client);
    }

	public function testFailToRequestWithInvalidUrl()
	{
		$this->expectException(Exception::class);
		$client = new OneflowSDK('http://127.0.0.1:1/api', 'token', 'secret');
		$client->request('GET', '/wrongPath');
	}

    public function testFailToRequestWithNonUrl()
	{
        $client = new OneflowSDK(
            'apiPath',
            'token',
            'secret'
        );

        $response = $client->request('GET', '/wrongPath');
        $this->assertEquals(false, $response);
    }

    public function testDefaultRetryFunctionsAreCalledOnError()
	{
        $client = new OneflowSDKStub(
            'http://localhost:3000/api',
            'token',
            'secret'
		);

		$response = $client->request('GET', '/wrongPath');
		$this->assertStringContainsString('{"message":"Token Not Found"}', $response);
	}

	public function testCustomRetryFunctionsAreCalledOnError()
	{       
		$retryDelayCalls = 0;
		$retryConditionCalls = 0;
		$retryDelay = function () use (&$retryDelayCalls) {
			$retryDelayCalls++;
		};
		$retryCondition = function () use (&$retryConditionCalls) {
			$retryConditionCalls++;
			return true;
		};
        
		$client = new OneflowSDKStub(
			'http://localhost:3000/api',
			'token',
			'secret',
			(object)['retries' => 1, 'retryDelay' => $retryDelay, 'retryCondition' =>  $retryCondition]
		);

		$response = $client->request('GET', '/wrongPath');
		$this->assertSame(1, $retryDelayCalls);
		$this->assertSame(1, $retryConditionCalls);
	}
}
