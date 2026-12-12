<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title ?? 'Water Billing System' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
@php
    $user = auth()->user();
    $zoneId = session('selected_zone_id');
    $zone = $zoneId ? \Illuminate\Support\Facades\DB::table('zones')->where('id', $zoneId)->first() : null;
@endphp

<div class="min-h-screen flex">
    <!-- Left Sidebar (Navy Blue + Sky Blue Accents) -->
  <aside class="w-72 bg-sky-950 text-white border-r border-sky-900 p-4 space-y-1.5 shrink-0 overflow-y-auto max-h-screen">
    <div class="pb-3 mb-2 border-b border-sky-800">
        <div class="flex items-center gap-2">
            <span aria-hidden="true" class="text-sky-300 text-base">&#128167;</span>
            <span class="font-bold text-lg text-sky-300">Water Billing</span>
        </div>
        <p class="text-xs text-sky-200/80 mt-1 flex items-center gap-1.5">
            <span aria-hidden="true" class="text-sky-300">&#128205;</span>
            <span>Zone: <strong class="text-white font-medium">{{ $zone ? $zone->number . ' - ' . $zone->zone : 'None' }}</strong></span>
        </p>
    </div>

    <a href="/dashboard" class="flex items-center gap-2 px-3 py-2 rounded-lg bg-sky-600 text-sm font-medium text-white">
        <span aria-hidden="true">&#9635;</span>
        <span>Overview</span>
    </a>

    <!-- ADMINISTRATOR -->
    <div>
        <button type="button" data-toggle-sub="#sub-admin" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#9881;</span>
                <span>ADMINISTRATOR</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-admin" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/admin/users" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128100;</span>
                <span>USER ADMIN</span>
            </a>
            <a href="/dashboard/admin/company" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#127970;</span>
                <span>COMPANY ADM</span>
            </a>
            <a href="/dashboard/admin/zones" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128205;</span>
                <span>ZONE ADM</span>
            </a>
            <a href="/dashboard/admin/backup-db" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128190;</span>
                <span>BACKUP DB</span>
            </a>
            <a href="/dashboard/admin/audit-trail" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128220;</span>
                <span>AUDIT TRAIL</span>
            </a>
        </div>
    </div>

    <!-- CLIENT REG -->
    <div>
        <button type="button" data-toggle-sub="#sub-clients" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#128101;</span>
                <span>CLIENT REG</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-clients" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/clients/new" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#10133;</span>
                <span>New client</span>
            </a>
            <a href="/dashboard/clients/edit" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9998;</span>
                <span>Edit client</span>
            </a>
            <a href="/dashboard/clients/multi-edit" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9998;</span>
                <span>Multi Edit</span>
            </a>
            <a href="/dashboard/clients/transfer" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#8644;</span>
                <span>Acc Taken Over</span>
            </a>
            <a href="/dashboard/clients" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128065;</span>
                <span>View client</span>
            </a>
            <a href="/dashboard/clients/trail" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128337;</span>
                <span>Acc trail</span>
            </a>
            <a href="/dashboard/clients/tally" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#35;</span>
                <span>Clients Tally</span>
            </a>
            <a href="/dashboard/clients/status-tally" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9745;</span>
                <span>Client Status Tally</span>
            </a>
        </div>
    </div>

    <!-- METERS I -->
    <div>
        <button type="button" data-toggle-sub="#sub-meters" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#9200;</span>
                <span>METERS I</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-meters" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/meters/admin" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9881;</span>
                <span>Meters Admin</span>
            </a>
            <a href="/dashboard/meters" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128203;</span>
                <span>Meters Reg</span>
            </a>
            <a href="/dashboard/meters/trail" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128337;</span>
                <span>Meter trail</span>
            </a>
        </div>
    </div>

    <!-- PRODUCTION -->
    <div>
        <button type="button" data-toggle-sub="#sub-production" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#9685;</span>
                <span>PRODUCTION</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-production" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/production" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128167;</span>
                <span>PRODUCTION</span>
            </a>
            <a href="/dashboard/production/master-meters" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9200;</span>
                <span>MASTER METERS</span>
            </a>
            <a href="/dashboard/production/consumption-reports" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128202;</span>
                <span>Production / Consumption Reports</span>
            </a>
            <a href="/dashboard/production/water-flow" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#127754;</span>
                <span>WATER FLOW REPORT</span>
            </a>
        </div>
    </div>

    <!-- BILLING -->
    <div>
        <button type="button" data-toggle-sub="#sub-billing" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#128196;</span>
                <span>BILLING</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-billing" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/billing/print" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128424;</span>
                <span>PRINT BILL</span>
            </a>
            <a href="/dashboard/billing/single" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128196;</span>
                <span>Single Billing</span>
            </a>
            <a href="/dashboard/billing/multi" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128450;</span>
                <span>Multi Billing</span>
            </a>
            <a href="/dashboard/billing/field" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128221;</span>
                <span>Field Billing</span>
            </a>
            <a href="/dashboard/billing/bills-report-1" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128202;</span>
                <span>Bills Report I</span>
            </a>
            <a href="/dashboard/billing/non-water-bills" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128178;</span>
                <span>Non Water Bills</span>
            </a>
            <a href="/dashboard/billing/mini-statement" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128195;</span>
                <span>MiniStatement</span>
            </a>
            <a href="/dashboard/billing/full-statement" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128196;</span>
                <span>Full Statement</span>
            </a>
            <a href="/dashboard/billing/bills-report-2" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128202;</span>
                <span>Bills Report II</span>
            </a>
            <a href="/dashboard/billing/consumption-report" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128167;</span>
                <span>Consumption Report</span>
            </a>
            <a href="/dashboard/billing/unread-meters" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9888;</span>
                <span>Unread water meters</span>
            </a>
        </div>
    </div>

    <!-- DAMAGES -->
    <div>
        <button type="button" data-toggle-sub="#sub-damages" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#128295;</span>
                <span>DAMAGES</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-damages" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/damages" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128295;</span>
                <span>DAMAGES</span>
            </a>
        </div>
    </div>

    <!-- ACCOUNTS -->
    <div>
        <button type="button" data-toggle-sub="#sub-accounts" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#128179;</span>
                <span>ACCOUNTS</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-accounts" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/accounts/payment-codes" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128273;</span>
                <span>Payments codes</span>
            </a>
            <a href="/dashboard/accounts/payment-uploads" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128228;</span>
                <span>Payment Uploads</span>
            </a>
            <a href="/dashboard/accounts/link-slips" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128279;</span>
                <span>Link slips</span>
            </a>
            <a href="/dashboard/accounts/pay-notifications" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128276;</span>
                <span>Pay notification</span>
            </a>
            <a href="/dashboard/accounts/receipts" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#129534;</span>
                <span>Receipts</span>
            </a>
            <a href="/dashboard/accounts/receipts-reports" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128202;</span>
                <span>Receipts Reports</span>
            </a>
            <a href="/dashboard/accounts/revenue" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128176;</span>
                <span>Accounts Report I</span>
            </a>
            <a href="/dashboard/accounts/balance-report" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9878;</span>
                <span>Pending Balances report</span>
            </a>
            <a href="/dashboard/accounts/detailed-balances" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128203;</span>
                <span>Detailed Pending Balances</span>
            </a>
            <a href="/dashboard/accounts/paypoint-report" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#127974;</span>
                <span>Paypoint Report</span>
            </a>
            <a href="/dashboard/accounts/bill-payment-report" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128181;</span>
                <span>Bill/Payment Report</span>
            </a>
        </div>
    </div>

    <!-- SMS -->
    <div>
        <button type="button" data-toggle-sub="#sub-sms" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#128172;</span>
                <span>SMS</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-sms" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/sms/billing" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128196;</span>
                <span>Billing sms</span>
            </a>
            <a href="/dashboard/sms/custom" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9999;</span>
                <span>Custom sms</span>
            </a>
            <a href="/dashboard/sms/send" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9993;</span>
                <span>Send sms</span>
            </a>
            <a href="/dashboard/sms/view" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128233;</span>
                <span>View sms</span>
            </a>
            <a href="/dashboard/sms/contacts" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128211;</span>
                <span>Edit contacts</span>
            </a>
        </div>
    </div>

    <!-- INVENTORY -->
    <div>
        <button type="button" data-toggle-sub="#sub-inventory" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#128230;</span>
                <span>INVENTORY</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-inventory" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/inventory/categories" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#127991;</span>
                <span>ITEM CATEGORIES</span>
            </a>
            <a href="/dashboard/inventory/suppliers" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128666;</span>
                <span>SUPPLIERS</span>
            </a>
            <a href="/dashboard/inventory" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128230;</span>
                <span>INVENTORY</span>
            </a>
            <a href="/dashboard/inventory/stock-adjustment" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9878;</span>
                <span>STOCK ADJUSTMENT</span>
            </a>
            <a href="/dashboard/inventory/purchases-req" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128221;</span>
                <span>PURCHASES REQ</span>
            </a>
            <a href="/dashboard/inventory/quotation-request" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128196;</span>
                <span>REQUEST FOR QUOTATION</span>
            </a>
            <a href="/dashboard/inventory/lpos" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128209;</span>
                <span>L.P.O'S &amp; L.S.O'S</span>
            </a>
            <a href="/dashboard/inventory/purchases" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128229;</span>
                <span>GOODS RECEIVED</span>
            </a>
            <a href="/dashboard/inventory/stores-issue" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128228;</span>
                <span>STORES ISSUE</span>
            </a>
            <a href="/dashboard/inventory/gatepass" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128679;</span>
                <span>GATE PASS</span>
            </a>
            <a href="/dashboard/inventory/stock-card" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128199;</span>
                <span>STOCK CARD</span>
            </a>
        </div>
    </div>
 <!-- FLEET MANAGEMENT -->
    <div>
        <button type="button" data-toggle-sub="#sub-mapping" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#128666;</span>
                <span>FLEET MANAGEMENT</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-mapping" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/mapping/geo-map" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128506;</span>
                <span>FLEET MANAGEMENT</span>
            </a>
        </div>
    </div>



    <!-- MAPPING -->
    <div>
        <button type="button" data-toggle-sub="#sub-mapping" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#127758;</span>
                <span>MAPPING</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-mapping" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/mapping/geo-map" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128506;</span>
                <span>Geo-Map</span>
            </a>
        </div>
    </div>

    <!-- REPORT -->
    <div>
        <button type="button" data-toggle-sub="#sub-reports" class="menu-toggle w-full text-left px-3 py-2 rounded-lg text-sm text-sky-100 hover:bg-sky-900 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span aria-hidden="true" class="text-sky-300">&#128202;</span>
                <span>REPORT</span>
            </span>
            <span class="text-xs text-sky-300">+</span>
        </button>
        <div id="sub-reports" class="hidden pl-4 mt-1 space-y-1 border-l border-sky-800">
            <a href="/dashboard/reports/graph-summary" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128200;</span>
                <span>Graph Summary</span>
            </a>
            <a href="/dashboard/reports/refund-deposit" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#8617;</span>
                <span>REFUND DEPOSIT</span>
            </a>
            <a href="/dashboard/reports/banking" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#127974;</span>
                <span>UNPROCESSED NOTIFICATION</span>
            </a>
            <a href="/dashboard/reports/master-distribution" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128203;</span>
                <span>MASTER METERS REPORT</span>
            </a>
            <a href="/dashboard/reports/accounts-activity" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128202;</span>
                <span>ACTIVITIES DISTRIBUTION REPORT</span>
            </a>
            <a href="/dashboard/reports/debtors" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128201;</span>
                <span>DEBTORS REPORT</span>
            </a>
            <a href="/dashboard/reports/creditors" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128179;</span>
                <span>CREDITORS REPORT</span>
            </a>
            <a href="/dashboard/reports/aging" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#9203;</span>
                <span>AGING ANALYSIS REPORT</span>
            </a>
            <a href="/dashboard/reports/consumer-analysis" class="flex items-center gap-2 px-3 py-1.5 rounded text-xs text-sky-200/85 hover:text-white hover:bg-sky-900/70">
                <span aria-hidden="true">&#128101;</span>
                <span>CONSUMERS ANALYSIS REPORT</span>
            </a>
        </div>
    </div>
</aside> 

    <!-- Right Side -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Bar (White) -->
        <header class="h-14 px-6 bg-white border-b border-sky-100 flex items-center justify-end gap-3 shadow-2xs">
            <span class="text-sm text-sky-950/75">
                User: <strong id="username" class="text-sky-950 font-semibold">{{ $user->username ?? 'Guest' }}</strong>
            </span>
            <form action="/logout" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg text-sm font-medium bg-sky-50 hover:bg-sky-100 text-sky-900 border border-sky-200 cursor-pointer">
                    Logout
                </button>
            </form>
        </header>

        <!-- Main Content -->
        <main id="content" class="p-8 lg:p-10 max-w-7xl w-full space-y-8">
            {{ $slot }}
        </main>
    </div>
</div>

@livewireScripts

<script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.menu-toggle');
        if (!btn) return;
        const target = document.querySelector(btn.getAttribute('data-toggle-sub'));
        if (target) target.classList.toggle('hidden');
    });
</script>
</body>
</html>