<?php

namespace BitrixAddressAPI\Crm;

use Bitrix\Crm\EntityAddressType;
use Bitrix\Location\Entity\Address;
use Bitrix\Location\Entity\Location;
use Bitrix\Location\Entity\Location\Type;
use BitrixAddressAPI\Address\GeocodeParts;

final class LeadAddressWriter
{
	private const SOURCE_CODE = 'GOOGLE';
	private const LANGUAGE_ID = 'en';

	// Google component => Bitrix location address field type
	private const LOCATION_FIELD_MAP = [
		'postal_code'                 => 50,
		'country'                     => 100,
		'administrative_area_level_1' => 200,
		'administrative_area_level_2' => 210,
		'locality'                    => 310,
		'route'                       => 340,
		'street_number'               => 400,
		'full_address'                => 410,
	];

	/**
	 * Creates Location + Address + registers CRM address.
	 * Returns LOC_ADDR_ID.
	 */
	public function writeToLead(int $leadId, GeocodeParts $p): int
	{
		$fieldCollection = $this->buildLocationFieldCollection($p);

		$location = (new Location())
			->setExternalId($p->placeId)
			->setSourceCode(self::SOURCE_CODE)
			->setType(Type::ADDRESS_LINE_1)
			->setName($p->fullAddress())
			->setLanguageId(self::LANGUAGE_ID)
			->setLatitude($p->lat)
			->setLongitude($p->lon);

		foreach ($fieldCollection as $type => $value) {
			$location->setFieldValue((int)$type, (string)$value);
		}

		$res = $location->save();
		if (!$res->isSuccess()) {
			throw new \RuntimeException('Location save failed: ' . implode('; ', $res->getErrorMessages()));
		}

		$address = (new Address(self::LANGUAGE_ID))
			->setLatitude($p->lat)
			->setLongitude($p->lon)
			->setLocation($location);

		// connection to CRM Lead
		$address->addLink('1.1.' . $leadId, 'CRM_LEAD_ADDRESS');

		foreach ($fieldCollection as $type => $value) {
			$address->setFieldValue((int)$type, (string)$value);
		}

		$res = $address->save();
		if (!$res->isSuccess()) {
			throw new \RuntimeException('Address save failed: ' . implode('; ', $res->getErrorMessages()));
		}

		$crmFields = [
			'ADDRESS_1'    => $p->address1,
			'ADDRESS_2'    => $p->address2,
			'CITY'         => $p->city,
			'REGION'       => $p->state,
			'PROVINCE'     => $p->province,
			'POSTAL_CODE'  => $p->zip,
			'COUNTRY'      => $p->country,
			'COUNTRY_CODE' => $p->countryCode,
			'LOC_ADDR_ID'  => $address->getId(),
		];

		\Bitrix\Crm\EntityAddress::register(
			\CCrmOwnerType::Lead,
			$leadId,
			EntityAddressType::Primary,
			$crmFields
		);

		return (int)$address->getId();
	}

	private function buildLocationFieldCollection(GeocodeParts $p): array
	{
		return array_filter([
			self::LOCATION_FIELD_MAP['postal_code'] => $p->zip,
			self::LOCATION_FIELD_MAP['country'] => $p->country,
			self::LOCATION_FIELD_MAP['administrative_area_level_1'] => $p->state,
			self::LOCATION_FIELD_MAP['administrative_area_level_2'] => $p->province,
			self::LOCATION_FIELD_MAP['locality'] => $p->city,
			self::LOCATION_FIELD_MAP['route'] => $p->route,
			self::LOCATION_FIELD_MAP['street_number'] => $p->streetNumber,
			self::LOCATION_FIELD_MAP['full_address'] => $p->fullAddress(),
		], static fn($v) => $v !== null && $v !== '');
	}
}
