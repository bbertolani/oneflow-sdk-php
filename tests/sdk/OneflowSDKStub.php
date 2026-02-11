<?php

declare(strict_types=1);


final class OneflowSDKStub extends OneflowSDK
{
	public array $statusSequence = [];

	private function callRetryCondition($status, $method, $path)
	{
		$condition = $this->retryCondition;
		if (is_string($condition) && str_starts_with($condition, 'OneflowSDK::')) {
			$methodName = substr($condition, strlen('OneflowSDK::'));
			$ref = new ReflectionMethod(OneflowSDK::class, $methodName);
			$ref->setAccessible(true);
			return $ref->invoke(null, $status, $method, $path);
		}

		return call_user_func($condition, $status, $method, $path);
	}

	private function callRetryDelay($attempt, $status): void
	{
		$delay = $this->retryDelay;
		if (is_string($delay) && str_starts_with($delay, 'OneflowSDK::')) {
			$methodName = substr($delay, strlen('OneflowSDK::'));
			$ref = new ReflectionMethod(OneflowSDK::class, $methodName);
			$ref->setAccessible(true);
			$ref->invoke(null, $attempt, $status);
			return;
		}

		call_user_func($delay, $attempt, $status);
	}

	public function request($method, $path, $jsonData=null, $optional_headers = null)
	{
		$attempt = 0;
		$response = '{"message":"Token Not Found"}';
		while ($attempt < $this->retries) {
			$status = $this->statusSequence[$attempt] ?? '404';
			if (!$this->callRetryCondition($status, $method, $path)) {
				break;
			}
			$attempt++;
			$this->callRetryDelay($attempt, $status);
		}

		return $response;
	}
}
