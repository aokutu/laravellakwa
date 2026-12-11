<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/logout', fn () => 'Logout');
Route::get('/zones/select', fn () => response()->json(['status' => 'zone selected']));

// Administrator
Route::prefix('admin')->group(function () {
    Route::get('/users', fn () => 'User Admin');
    Route::get('/company', fn () => 'Company Admin');
    Route::get('/zones', fn () => 'Zone Admin');
    Route::get('/backup', fn () => 'Backup Database');
    Route::get('/audit-trail', fn () => 'Audit Trail');
});

// Client Registration
Route::prefix('clients')->group(function () {
    Route::get('/create', fn () => 'New Client');
    Route::get('/edit', fn () => 'Edit Client');
    Route::get('/multi-edit', fn () => 'Multi Edit Clients');
    Route::get('/transfer', fn () => 'Account Taken Over');
    Route::get('/registry', fn () => 'View Clients');
    Route::get('/trail', fn () => 'Account Trail');
    Route::get('/tally', fn () => 'Clients Tally');
    Route::get('/status-tally', fn () => 'Client Status Tally');
});

// Meters
Route::prefix('meters')->group(function () {
    Route::get('/admin', fn () => 'Meters Admin');
    Route::get('/registry', fn () => 'Meters Registry');
    Route::get('/trail', fn () => 'Meter Trail');
});

// Production
Route::prefix('production')->group(function () {
    Route::get('/billing', fn () => 'Production Billing');
    Route::get('/master-meters', fn () => 'Master Meters & Consumption Reports');
    Route::get('/water-flow', fn () => 'Water Flow Report');
});

// Billing
Route::prefix('billing')->group(function () {
    Route::get('/print', fn () => 'Print Bill');
    Route::get('/single', fn () => 'Single Billing');
    Route::get('/multi', fn () => 'Multi Billing');
    Route::get('/field', fn () => 'Field Billing');
    Route::get('/reports/bills-1', fn () => 'Bills Report I');
    Route::get('/reports/non-water', fn () => 'Non-Water Bills');
    Route::get('/statements/mini', fn () => 'Mini Statement');
    Route::get('/statements/full', fn () => 'Full Statement');
    Route::get('/reports/bills-2', fn () => 'Bills Report II');
    Route::get('/reports/consumption', fn () => 'Consumption Report');
    Route::get('/reports/unread-meters', fn () => 'Unread Water Meters');
});

// Damages
Route::prefix('damages')->group(function () {
    Route::get('/', fn () => 'Damages');
});

// Accounts
Route::prefix('accounts')->group(function () {
    Route::get('/payment-codes', fn () => 'Payment Codes');
    Route::get('/bank-statements', fn () => 'Payment Uploads');
    Route::get('/link-slips', fn () => 'Link Slips');
    Route::get('/pay-notifications', fn () => 'Pay Notifications');
    Route::get('/receipts', fn () => 'Receipts');
    Route::get('/reports/receipts', fn () => 'Receipts Report');
    Route::get('/reports/revenue', fn () => 'Accounts Report I');
    Route::get('/reports/pending-balances', fn () => 'Pending Balances Report');
    Route::get('/reports/detailed-pending', fn () => 'Detailed Pending Balances');
    Route::get('/reports/paypoint', fn () => 'Paypoint Report');
    Route::get('/reports/bill-payment', fn () => 'Bill/Payment Report');
});

// SMS
Route::prefix('sms')->group(function () {
    Route::get('/billing', fn () => 'Billing SMS');
    Route::get('/custom', fn () => 'Custom SMS');
    Route::get('/send', fn () => 'Send SMS / Email');
    Route::get('/view', fn () => 'View SMS');
    Route::get('/contacts', fn () => 'Edit Contacts');
});

// Inventory
Route::prefix('inventory')->group(function () {
    Route::get('/categories', fn () => 'Item Categories');
    Route::get('/suppliers', fn () => 'Suppliers');
    Route::get('/items', fn () => 'Inventory');
    Route::get('/stock-adjustment', fn () => 'Stock Adjustment');
    Route::get('/purchase-requests', fn () => 'Purchases Request');
    Route::get('/quotations', fn () => 'Request for Quotation');
    Route::get('/lpos-lsos', fn () => 'LPOs & LSOs');
    Route::get('/goods-received', fn () => 'Goods Received');
    Route::get('/stores-issue', fn () => 'Stores Issue Notes');
    Route::get('/gate-pass', fn () => 'Gate Pass');
    Route::get('/stock-card', fn () => 'Stock Card');
});

// Mapping
Route::prefix('mapping')->group(function () {
    Route::get('/geo-map', fn () => 'Geo-Map');
});

// Reports
Route::prefix('reports')->group(function () {
    Route::get('/graph-summary', fn () => 'Graph Summary');
    Route::get('/refund-deposit', fn () => 'Refund Deposit');
    Route::get('/unprocessed-notifications', fn () => 'Unprocessed Notifications');
    Route::get('/master-distribution', fn () => 'Master Meters Report');
    Route::get('/activities-distribution', fn () => 'Activities Distribution Report');
    Route::get('/debtors', fn () => 'Debtors Report');
    Route::get('/creditors', fn () => 'Creditors Report');
    Route::get('/aging', fn () => 'Aging Analysis Report');
    Route::get('/consumer-analysis', fn () => 'Consumers Analysis Report');
});
