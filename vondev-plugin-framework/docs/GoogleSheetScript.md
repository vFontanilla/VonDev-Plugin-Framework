const CONFIG = {
  sheetName: 'Orders',
  sharedSecret: 'replace-this-with-your-secret',
};

const HEADERS = [
  'Received At',
  'Event',
  'Source',
  'Payload Timestamp',
  'Message',
  'Order ID',
  'Customer',
  'Email',
  'Total',
  'Currency',
  'Status',
  'Created At',
  'Raw JSON',
];

function doGet(e) {
  return jsonResponse({
    success: true,
    message: 'VonDev Google Sheets endpoint is online. Use POST to send data.',
    timestamp: formatDate(new Date()),
  });
}

function doPost(e) {
  try {
    const payload = parsePayload(e);

    if (!isAuthorized(payload)) {
      return jsonResponse({
        success: false,
        message: 'Unauthorized: invalid shared secret.',
      });
    }

    const sheet = getSheet();
    const data = payload.data || {};

    sheet.appendRow([
      formatDate(new Date()),
      payload.event || '',
      payload.source || '',
      formatDate(payload.timestamp_iso || payload.timestamp || ''),
      data.message || '',
      data.order_id || '',
      data.customer || '',
      data.email || '',
      data.total || '',
      data.currency || '',
      data.status || '',
      formatDate(data.created_at_iso || data.created_at || ''),
      JSON.stringify(payload),
    ]);

    return jsonResponse({
      success: true,
      message: 'Payload appended to Google Sheet.',
      event: payload.event || '',
      source: payload.source || '',
    });
  } catch (error) {
    return jsonResponse({
      success: false,
      message: error && error.message ? error.message : String(error),
    });
  }
}

function parsePayload(e) {
  if (!e || !e.postData || !e.postData.contents) {
    throw new Error('Missing POST body.');
  }

  if (e.parameter && e.parameter.payload) {
    return JSON.parse(e.parameter.payload);
  }

  return JSON.parse(e.postData.contents);
}

function isAuthorized(payload) {
  return Boolean(
    payload &&
      payload.secret &&
      CONFIG.sharedSecret &&
      payload.secret === CONFIG.sharedSecret
  );
}

function getSheet() {
  const spreadsheet = SpreadsheetApp.getActiveSpreadsheet();
  let sheet = spreadsheet.getSheetByName(CONFIG.sheetName);

  if (!sheet) {
    sheet = spreadsheet.insertSheet(CONFIG.sheetName);
  }

  ensureHeaders(sheet);

  return sheet;
}

function ensureHeaders(sheet) {
  const firstRow = sheet.getRange(1, 1, 1, HEADERS.length).getValues()[0];
  const hasHeaders = firstRow.some((value) => value !== '');

  if (!hasHeaders) {
    sheet.getRange(1, 1, 1, HEADERS.length).setValues([HEADERS]);
    sheet.setFrozenRows(1);
  }
}

function formatDate(value) {
  const date = value instanceof Date ? value : new Date(value);

  if (Number.isNaN(date.getTime())) {
    return value || '';
  }

  return Utilities.formatDate(date, Session.getScriptTimeZone(), 'MMMM d, yyyy h:mm a');
}

function jsonResponse(data) {
  return ContentService
    .createTextOutput(JSON.stringify(data))
    .setMimeType(ContentService.MimeType.JSON);
}
