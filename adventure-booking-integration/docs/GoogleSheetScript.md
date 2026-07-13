const CONFIG = {
  sheetName: 'Orders',
  sharedSecret: 'replace-this-with-your-secret',
};

const HEADERS = [
  'Source',
  'Received At',
  'Order ID',
  'Product Name',
  'Quantity',
  'Customer',
  'Email',
  'Total',
  'Currency',
  'Status',
  'Message',
  'Created At',
];

function doGet(e) {
  return jsonResponse({
    success: true,
    message: 'Adventure Booking Integration Google Sheets endpoint is online. Use POST to send data.',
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

    const data = payload.data || {};

    if (isConnectionTest(payload, data)) {
      return jsonResponse({
        success: true,
        message: 'Google Sheets connection test succeeded. No sheet row was created.',
        event: payload.event || '',
        source: payload.source || '',
        test_mode: true,
      });
    }

    const sheet = getSheet();
    const rowValues = buildRow(payload, data);
    const orderRow = data.order_id ? findOrderRow(sheet, data.order_id) : 0;

    if (orderRow > 1) {
      sheet.getRange(orderRow, 1, 1, HEADERS.length).setValues([rowValues]);
    } else {
      sheet.appendRow(rowValues);
    }

    return jsonResponse({
      success: true,
      message: orderRow > 1 ? 'Payload updated in Google Sheet.' : 'Payload appended to Google Sheet.',
      event: payload.event || '',
      source: payload.source || '',
      order_id: data.order_id || '',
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

function isConnectionTest(payload, data) {
  return payload.event === 'connection.test' || data.test_mode === true;
}

function buildRow(payload, data) {
  return [
    payload.source || '',
    formatDate(new Date()),
    data.order_id || '',
    data.product_name || '',
    data.quantity || '',
    data.customer || '',
    data.email || '',
    data.total || '',
    data.currency || '',
    data.status || '',
    data.message || '',
    formatDate(data.created_at_iso || data.created_at || ''),
  ];
}

function findOrderRow(sheet, orderId) {
  const orderIdColumn = HEADERS.indexOf('Order ID') + 1;

  if (orderIdColumn < 1 || sheet.getLastRow() < 2) {
    return 0;
  }

  const values = sheet
    .getRange(2, orderIdColumn, sheet.getLastRow() - 1, 1)
    .getValues();
  const normalizedOrderId = String(orderId);

  for (let index = 0; index < values.length; index += 1) {
    if (String(values[index][0]) === normalizedOrderId) {
      return index + 2;
    }
  }

  return 0;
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
  const lastColumn = Math.max(sheet.getLastColumn(), HEADERS.length);
  const firstRow = sheet.getRange(1, 1, 1, lastColumn).getValues()[0];
  const hasHeaders = firstRow.some((value) => value !== '');

  if (!hasHeaders) {
    sheet.getRange(1, 1, 1, HEADERS.length).setValues([HEADERS]);
    sheet.setFrozenRows(1);
    return;
  }

  normalizeSheetLayout(sheet, firstRow);
  sheet.setFrozenRows(1);
}

function normalizeSheetLayout(sheet, currentHeaders) {
  const lastRow = sheet.getLastRow();
  const lastColumn = currentHeaders.length;
  const alreadyNormalized =
    lastColumn === HEADERS.length &&
    HEADERS.every((header, index) => currentHeaders[index] === header);

  if (alreadyNormalized) {
    return;
  }

  const rows = lastRow > 1
    ? sheet.getRange(2, 1, lastRow - 1, lastColumn).getValues()
    : [];
  const mappedRows = rows.map((row) =>
    HEADERS.map((header) => {
      const sourceIndex = currentHeaders.indexOf(header);
      return sourceIndex >= 0 ? row[sourceIndex] : '';
    })
  );

  sheet.clearContents();
  sheet.getRange(1, 1, 1, HEADERS.length).setValues([HEADERS]);

  if (mappedRows.length > 0) {
    sheet.getRange(2, 1, mappedRows.length, HEADERS.length).setValues(mappedRows);
  }

  const extraColumns = sheet.getMaxColumns() - HEADERS.length;

  if (extraColumns > 0) {
    sheet.deleteColumns(HEADERS.length + 1, extraColumns);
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
