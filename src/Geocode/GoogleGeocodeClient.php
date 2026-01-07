<?php

namespace BitrixAddressAPI\Geocode;

use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;

final class GoogleGeocodeClient
{
	private const URL = 'https://geocode.googleapis.com/v4beta/geocode/address/';

	private HttpClient $http;

	public function __construct(?HttpClient $http = null)
	{
		$this->http = $http ?? new HttpClient([
			'version' => '1.1',
			'socketTimeout' => 30,
			'streamTimeout' => 30,
			'redirect' => true,
			'redirectMax' => 5,
		]);

		$this->http
			->setHeader('Content-Type', 'application/json')
			->setHeader('X-Goog-Api-Key', $this->getApiKeyFromBitrixLocationSource());
	}

	private function getApiKeyFromBitrixLocationSource(): string
	{
		$sourceService = \Bitrix\Location\Service\SourceService::getInstance();
		$source = $sourceService->getSource();
		$config = $source->getConfig();

		return (string)$config->getValue('API_KEY_BACKEND');
	}

	/**
	 * @return array Decoded JSON of Google Geocode response
	 */
	public function geocodeAddress(string $address): array
	{
		$url = self::URL . urlencode($address);
		$response = $this->http->get($url);

		return Json::decode($response);
	}
}
