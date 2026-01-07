# Bitrix24: Save Google Geocode address into Lead (internal API)

This repository shows how to persist Google Geocode results into Bitrix24 CRM Lead address field using internal entities:
- Bitrix\Location\Entity\Location
- Bitrix\Location\Entity\Address
- Bitrix\Crm\EntityAddress

## What it does
- Calls Google Geocode API
- Creates Location + Address with coordinates and structured parts
- Registers CRM address (LOC_ADDR_ID) for a Lead

## What it is NOT
- Not a Bitrix module
- Not a production-ready library

## Requirements
- Bitrix (on-prem)
- Configured Google Maps / Location source in Bitrix (`API_KEY_BACKEND`)

## Usage
Run `examples/save_address_to_lead.php` inside Bitrix context:

`/examples/save_address_to_lead.php?leadId=123&q=1643%20East%2013th%20Street%20Brooklyn`
