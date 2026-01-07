<?php

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

use BitrixAddressAPI\Address\GeocodeParser;
use BitrixAddressAPI\Crm\LeadAddressWriter;
use BitrixAddressAPI\Geocode\GoogleGeocodeClient;

$leadId = (int)($_GET['leadId'] ?? 0);
$addressText = (string)($_GET['q'] ?? '');

if ($leadId <= 0 || trim($addressText) === '') {
	echo "Usage: ?leadId=123&q=1643%20East%2013th%20Street%20Brooklyn\n";
	return;
}

$client = new GoogleGeocodeClient();
$parser = new GeocodeParser();
$writer = new LeadAddressWriter();

$geoResponse = $client->geocodeAddress($addressText);
$parts = $parser->parseFirstResult($geoResponse);

if (!$parts) {
	echo "No geocode result\n";
	return;
}

$locAddrId = $writer->writeToLead($leadId, $parts);

echo "OK. LOC_ADDR_ID=" . $locAddrId . "\n";
