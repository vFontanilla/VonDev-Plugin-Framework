# Google Sheets Automation Workflow

This document explains how the Platform Integration plugin automates WooCommerce order syncing into Google Sheets.

## Purpose

The automation removes manual order tracking work by sending selected WooCommerce order data directly to a Google Sheet.

It is designed to:

- Sync only selected products.
- Show product name and quantity clearly.
- Keep order status updated.
- Avoid duplicate rows.
- Let admins test the connection safely.

## Workflow Overview

```text
WooCommerce Order
-> Platform Integration Plugin
-> Google Apps Script
-> Google Sheet
```

## Step-by-Step Flow

1. Admin configures the integration in WordPress.

   The admin enters:

   - Google Apps Script URL
   - Webhook secret
   - tracked WooCommerce product IDs
   - Google Sheets enable/disable setting

2. Admin tests the connection.

   The plugin sends a test payload to Google Apps Script.

   The Apps Script validates the webhook secret and returns a success response.

   The test does not create a Google Sheet row.

3. Customer places a WooCommerce order.

   WooCommerce triggers a new order event.

4. Plugin checks if the order should sync.

   The plugin confirms:

   - Google Sheets sync is enabled.
   - Apps Script URL is configured.
   - Webhook secret is configured.
   - The order contains at least one tracked product ID.

5. Plugin prepares the order data.

   The payload includes:

   - source
   - order ID
   - product name
   - quantity
   - customer name
   - email
   - total
   - currency
   - status
   - message
   - created date

6. Plugin sends the payload to Google Apps Script.

   The webhook secret is included so the script can verify the request.

7. Google Apps Script validates the request.

   The script checks:

   - the webhook secret
   - whether the request is a connection test
   - whether the request is a real order event

8. Google Sheet is updated.

   If the order is new, a new row is added.

   If the order already exists, the script finds the matching Order ID and updates the existing row.

9. Admin changes order status.

   When an admin updates an order status, such as pending to completed, the plugin sends another update.

   The matching Google Sheet row is updated with the latest status.

## Google Sheet Columns

The Google Sheet uses this clean admin-friendly layout:

```text
Source
Received At
Order ID
Product Name
Quantity
Customer
Email
Total
Currency
Status
Message
Created At
```

## Client Benefits

- Reduces manual data entry.
- Keeps order tracking organized.
- Makes purchased products easy to identify.
- Keeps order status visible.
- Prevents duplicate rows.
- Gives admins a safe connection test.
- Keeps the Google Sheet clean and readable.

## Important Notes

- The Google Apps Script must be deployed as a web app.
- The Apps Script URL must be pasted into the plugin settings.
- The webhook secret in WordPress and Apps Script must match.
- Only orders containing tracked product IDs are synced.
- The connection test verifies setup without inserting test data.
