<?php

namespace BitrixAddressAPI\Address;

final class GeocodeParser
{
	public function parseFirstResult(array $geocodeResponse): ?GeocodeParts
	{
		$geo = $geocodeResponse['results'][0] ?? null;
		if (!is_array($geo)) {
			return null;
		}

		$placeId = (string)($geo['placeId'] ?? '');
		if ($placeId === '') {
			return null;
		}

		$lat = $geo['location']['latitude'] ?? null;
		$lon = $geo['location']['longitude'] ?? null;

		$streetNumber = $this->comp($geo, 'street_number');
		$route = $this->comp($geo, 'route');

		$line1 = trim(implode(' ', array_filter([$streetNumber, $route])));

		$unit = $this->comp($geo, 'subpremise')
			?: $this->comp($geo, 'premise')
				?: $this->comp($geo, 'floor');

		$city = $this->comp($geo, 'locality')
			?: $this->comp($geo, 'postal_town')
				?: $this->comp($geo, 'sublocality');

		$state = $this->comp($geo, 'administrative_area_level_1', 'shortText');
		$zip = $this->comp($geo, 'postal_code');

		$province = $this->comp($geo, 'administrative_area_level_2');

		$country = $this->comp($geo, 'country');
		$countryCode = $this->comp($geo, 'country', 'shortText');

		return new GeocodeParts(
			placeId: $placeId,
			lat: $lat !== null ? (string)$lat : '',
			lon: $lon !== null ? (string)$lon : '',
			address1: $line1,
			address2: $unit ? ('Apt ' . $unit) : '',
			route: $route ?: '',
			streetNumber: $streetNumber ?: '',
			city: $city ?: '',
			state: $state ?: '',
			zip: $zip ?: '',
			province: $province ?: '',
			country: $country ?: '',
			countryCode: $countryCode ?: '',
		);
	}

	private function comp(array $geo, string $type, string $name = 'longText'): ?string
	{
		foreach (($geo['addressComponents'] ?? []) as $c) {
			$types = $c['types'] ?? [];
			if (in_array($type, $types, true)) {
				$v = (string)($c[$name] ?? '');
				return $v !== '' ? $v : null;
			}
		}
		return null;
	}
}
