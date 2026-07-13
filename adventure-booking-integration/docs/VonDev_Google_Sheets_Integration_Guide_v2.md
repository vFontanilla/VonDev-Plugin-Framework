# VonDev Google Sheets Integration

## AI-First Integration Architecture (Framework Edition)

> **Purpose**
>
> Build a reusable integration module that allows any future VonDev
> plugin---not just WooCommerce---to send data to Google Sheets using
> Google Apps Script.

------------------------------------------------------------------------

# Philosophy

Do **not** build a "WooCommerce → Google Sheets" plugin.

Instead, build a **Google Sheets Integration Module** that any plugin
can reuse.

Examples:

-   WooCommerce Orders
-   Contact Form submissions
-   Membership registrations
-   Inventory updates
-   Booking confirmations
-   CRM exports

The integration layer should not know where the data came from.

------------------------------------------------------------------------

# Architecture

``` text
Source Module
    │
    ├── WooCommerce
    ├── Elementor Form
    ├── Gravity Forms
    ├── PMPro
    ├── Custom Plugin
    └── REST API
            │
            ▼
GoogleSheetsService
            │
            ▼
HTTP POST (JSON)
            │
            ▼
Google Apps Script (Web App)
            │
            ▼
Google Spreadsheet
```

------------------------------------------------------------------------

# Why Google Apps Script?

For most client projects it is simpler than the official Google Sheets
API.

Advantages:

-   No OAuth implementation
-   No Google Cloud credentials in the plugin
-   Easy client onboarding
-   Fast deployment
-   Simple debugging

Use the official Google Sheets API only when enterprise authentication
is required.

------------------------------------------------------------------------

# Framework Folder Structure

``` text
src/
├── Integrations/
│   ├── GoogleSheets/
│   │   ├── GoogleSheetsService.php
│   │   ├── PayloadBuilder.php
│   │   ├── ConnectionTester.php
│   │   ├── Exceptions/
│   │   └── Contracts/
│   └── WooCommerce/
│       └── WooCommerceOrderSync.php
```

Responsibilities:

-   **WooCommerceOrderSync**: Collect WooCommerce order data.
-   **GoogleSheetsService**: Send JSON to Apps Script.
-   **PayloadBuilder**: Convert framework data into the payload format.
-   **ConnectionTester**: Verify connectivity from the settings page.

------------------------------------------------------------------------

# Google Apps Script Setup

1.  Create a Google Spreadsheet.
2.  Open **Extensions → Apps Script**.
3.  Add a script that:
    -   Receives POST requests
    -   Validates a shared secret
    -   Appends a row
    -   Returns a JSON response
4.  Deploy as **Web App**.
5.  Configure:
    -   Execute As: **Me**
    -   Access: **Anyone** (protected by your shared secret)
6.  Copy the generated `/exec` URL.

Store this URL in your plugin settings.

------------------------------------------------------------------------

# Security

Every request should include a shared secret.

Example:

``` json
{
  "secret":"your-secret-key",
  "event":"order.created",
  "data":{}
}
```

The Apps Script must reject requests with an invalid secret.

------------------------------------------------------------------------

# Plugin Settings

``` text
Google Sheets Integration

Apps Script URL

Webhook Secret

Connection Status

[Test Connection]

[Save Settings]
```

------------------------------------------------------------------------

# Event-Based Flow

Instead of tying the service to WooCommerce, think in events.

``` text
WooCommerce
    │
Order Created Event
    │
    ▼
GoogleSheetsService
```

Tomorrow the same service can process:

``` text
PMPro Member Registered
    │
    ▼
GoogleSheetsService
```

No code duplication.

------------------------------------------------------------------------

# Payload Standard

``` json
{
  "event":"order.created",
  "timestamp":"2026-07-07T14:30:00Z",
  "source":"woocommerce",
  "secret":"your-secret",
  "data":{
    "order_id":1234,
    "customer":"John Doe",
    "email":"john@example.com",
    "total":"1100"
  }
}
```

A consistent payload allows every integration to behave the same way.

For Google Apps Script Web Apps, send this JSON as a form field named
`payload`. This avoids generic Google `400 Bad Request` responses that
can happen with raw JSON POST bodies.

``` javascript
function parsePayload(e) {
  if (!e || !e.postData || !e.postData.contents) {
    throw new Error('Missing POST body.');
  }

  if (e.parameter && e.parameter.payload) {
    return JSON.parse(e.parameter.payload);
  }

  return JSON.parse(e.postData.contents);
}
```

------------------------------------------------------------------------

# Logging

Log:

-   Request sent
-   Success
-   Failure
-   Timeout
-   Unauthorized
-   Invalid response

Future improvements:

-   Retry queue
-   Manual resend
-   Failed request dashboard

------------------------------------------------------------------------

# AI Coding Rules

When extending this module:

1.  Keep source modules separate from destination services.
2.  Never put WooCommerce logic inside GoogleSheetsService.
3.  Never hardcode URLs.
4.  Always validate configuration before sending.
5.  Use framework logging.
6.  Return structured responses.
7.  Keep services reusable.

------------------------------------------------------------------------

# Long-Term Vision

``` text
VonDev Framework
    │
    ├── Google Sheets
    ├── Airtable
    ├── Notion
    ├── HubSpot
    ├── Clio
    ├── Salesforce
    └── Custom Webhook
```

Every source module sends data through a common integration contract.
Swapping destinations should require little or no change to business
logic.

------------------------------------------------------------------------

# MVP

-   Google Sheets settings page
-   Connection test
-   Shared secret
-   WooCommerce order sync
-   JSON POST
-   Apps Script receiver
-   Logging

Once complete, extract this into the **VonDev Framework** so every
future plugin can reuse it.
