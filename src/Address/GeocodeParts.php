<?php

namespace BitrixAddressAPI\Address;

final class GeocodeParts
{
	public function __construct(
		public readonly string $placeId,
		public readonly string $lat,
		public readonly string $lon,
		public readonly string $address1,
		public readonly string $address2,
		public readonly string $route,
		public readonly string $streetNumber,
		public readonly string $city,
		public readonly string $state,
		public readonly string $zip,
		public readonly string $province,
		public readonly string $country,
		public readonly string $countryCode,
	) {}

	public function fullAddress(): string
	{
		return trim($this->address1 . ($this->address2 !== '' ? ', ' . $this->address2 : ''));
	}
}
