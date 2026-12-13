<?php

use App\Livewire\Auth\Login;
use App\Support\ZoneAccountTable;
use App\Support\ZoneBillTable;
use App\Support\ZoneMeterTable;
use App\Support\ZoneNonWaterBillTable;
use App\Support\ZoneWaterAccountTable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/login', Login::class)->name('login');

Route::get('/dashboard/{section?}/{page?}', function (?string $section = null, ?string $page = null) {
    $zoneId = session('selected_zone_id');
    $zone = $zoneId ? DB::table('zones')->where('id', $zoneId)->first() : null;
    $zonesCount = Schema::hasTable('zones') ? DB::table('zones')->count() : 0;

    $today = now()->toDateString();
    $weekStart = now()->startOfWeek()->toDateString();
    $weekEnd = now()->endOfWeek()->toDateString();
    $monthStart = now()->startOfMonth()->toDateString();
    $monthEnd = now()->endOfMonth()->toDateString();
    $yearStart = now()->startOfYear()->toDateString();
    $yearEnd = now()->endOfYear()->toDateString();

    $metrics = Cache::remember("dashboard_metrics_{$today}", 120, function () use (
        $today,
        $weekStart,
        $weekEnd,
        $monthStart,
        $monthEnd,
        $yearStart,
        $yearEnd
    ) {
        $totalCustomers = 0;
        $totalMeters = 0;
        $dailyRevenue = 0.0;
        $weeklyRevenue = 0.0;
        $monthlyRevenue = 0.0;
        $yearlyRevenue = 0.0;

        if (Schema::hasTable('zones')) {
            $zoneNumbers = DB::table('zones')
                ->whereNotNull('number')
                ->pluck('number');

            foreach ($zoneNumbers as $number) {
                $suffix = (string) $number;

                $accountsTable = ZoneAccountTable::tableName($suffix);
                if (Schema::hasTable($accountsTable)) {
                    $totalCustomers += DB::table($accountsTable)->count();
                }

                $metersTable = ZoneMeterTable::tableName($suffix);
                if (Schema::hasTable($metersTable)) {
                    $totalMeters += DB::table($metersTable)->count();
                }

                $waterAccountsTable = ZoneWaterAccountTable::tableName($suffix);
                $billsTable = ZoneBillTable::tableName($suffix);
                $nonWaterBillsTable = ZoneNonWaterBillTable::tableName($suffix);

                $hasWaterAccounts = Schema::hasTable($waterAccountsTable);
                $hasBills = Schema::hasTable($billsTable);
                $hasNonWaterBills = Schema::hasTable($nonWaterBillsTable);

                // Daily
                $paymentsToday = $hasWaterAccounts
                    ? (float) DB::table($waterAccountsTable)->where('date', $today)->sum('credit')
                    : 0.0;
                $waterBillsToday = $hasBills
                    ? (float) DB::table($billsTable)->where('date', $today)->sum('billed')
                    : 0.0;
                $nonWaterBillsToday = $hasNonWaterBills
                    ? (float) DB::table($nonWaterBillsTable)->where('date', $today)->sum('amount')
                    : 0.0;
                $dailyRevenue += $paymentsToday - ($waterBillsToday + $nonWaterBillsToday);

                // Weekly
                $paymentsWeek = $hasWaterAccounts
                    ? (float) DB::table($waterAccountsTable)->whereBetween('date', [$weekStart, $weekEnd])->sum('credit')
                    : 0.0;
                $waterBillsWeek = $hasBills
                    ? (float) DB::table($billsTable)->whereBetween('date', [$weekStart, $weekEnd])->sum('billed')
                    : 0.0;
                $nonWaterBillsWeek = $hasNonWaterBills
                    ? (float) DB::table($nonWaterBillsTable)->whereBetween('date', [$weekStart, $weekEnd])->sum('amount')
                    : 0.0;
                $weeklyRevenue += $paymentsWeek - ($waterBillsWeek + $nonWaterBillsWeek);

                // Monthly
                $paymentsMonth = $hasWaterAccounts
                    ? (float) DB::table($waterAccountsTable)->whereBetween('date', [$monthStart, $monthEnd])->sum('credit')
                    : 0.0;
                $waterBillsMonth = $hasBills
                    ? (float) DB::table($billsTable)->whereBetween('date', [$monthStart, $monthEnd])->sum('billed')
                    : 0.0;
                $nonWaterBillsMonth = $hasNonWaterBills
                    ? (float) DB::table($nonWaterBillsTable)->whereBetween('date', [$monthStart, $monthEnd])->sum('amount')
                    : 0.0;
                $monthlyRevenue += $paymentsMonth - ($waterBillsMonth + $nonWaterBillsMonth);

                // Yearly
                $paymentsYear = $hasWaterAccounts
                    ? (float) DB::table($waterAccountsTable)->whereBetween('date', [$yearStart, $yearEnd])->sum('credit')
                    : 0.0;
                $waterBillsYear = $hasBills
                    ? (float) DB::table($billsTable)->whereBetween('date', [$yearStart, $yearEnd])->sum('billed')
                    : 0.0;
                $nonWaterBillsYear = $hasNonWaterBills
                    ? (float) DB::table($nonWaterBillsTable)->whereBetween('date', [$yearStart, $yearEnd])->sum('amount')
                    : 0.0;
                $yearlyRevenue += $paymentsYear - ($waterBillsYear + $nonWaterBillsYear);
            }
        }

        return [
            'totalCustomers' => $totalCustomers,
            'totalMeters' => $totalMeters,
            'dailyRevenue' => $dailyRevenue,
            'weeklyRevenue' => $weeklyRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'yearlyRevenue' => $yearlyRevenue,
        ];
    });

    $adminUsers = collect();

    if ($section === 'admin' && $page === 'users' && Schema::hasTable('users')) {
        $adminUsers = DB::table('users')
            ->select('username', 'accessrights')
            ->orderBy('username')
            ->get();
    }

    return view('dashboard-home', [
        'activeZone' => $zone,
        'zonesCount' => $zonesCount,
        'totalCustomers' => $metrics['totalCustomers'],
        'totalMeters' => $metrics['totalMeters'],
        'dailyRevenue' => $metrics['dailyRevenue'],
        'weeklyRevenue' => $metrics['weeklyRevenue'],
        'monthlyRevenue' => $metrics['monthlyRevenue'],
        'yearlyRevenue' => $metrics['yearlyRevenue'],
        'section' => $section ?? 'overview',
        'page' => $page,
        'adminUsers' => $adminUsers,
    ]);
})->middleware('auth')->name('dashboard');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

Route::get('/', function () {
    return view('welcome');
});

// Session & Zone Selection

Route::get('/zones/select', function () {
    return 'Zone selected';
});

// Administrator
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/users', function () {
        $users = Schema::hasTable('users')
            ? DB::table('users')
                ->select('username', 'accessrights')
                ->orderBy('username')
                ->get()
            : collect();

        return view('admin-users', [
            'users' => $users,
        ]);
    });
    Route::get('/company', function () {
        return 'Company Admin';
    });
    Route::get('/zones', function () {
        return 'Zone Admin';
    });
    Route::get('/backup', function () {
        return 'Backup Database';
    });
    Route::get('/audit-trail', function () {
        return 'Audit Trail';
    });
});

Route::post('/admin/users', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'username' => ['required', 'string', 'max:255', 'unique:users,username'],
        'password' => ['required', 'string', 'min:6'],
        'rights' => ['nullable', 'array'],
        'rights.*' => ['string', 'max:100'],
    ]);

    $accessRights = !empty($validated['rights'])
        ? implode(', ', $validated['rights'])
        : 'NONE';

    DB::table('users')->insert([
        'username' => $validated['username'],
        'password' => Hash::make($validated['password']),
        'accessrights' => $accessRights,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect('/dashboard/admin/users')->with('status', 'User added.');
})->middleware('auth');


// Client Registration
Route::prefix('clients')->group(function () {
    Route::get('/create', function () {
        return 'New Client';
    });
    Route::get('/edit', function () {
        return 'Edit Client';
    });
    Route::get('/multi-edit', function () {
        return 'Multi Edit Clients';
    });
    Route::get('/transfer', function () {
        return 'Account Taken Over';
    });
    Route::get('/registry', function () {
        return 'View Clients';
    });
    Route::get('/trail', function () {
        return 'Account Trail';
    });
    Route::get('/tally', function () {
        return 'Clients Tally';
    });
    Route::get('/status-tally', function () {
        return 'Client Status Tally';
    });
});

// Meters
Route::prefix('meters')->group(function () {
    Route::get('/admin', function () {
        return 'Meters Admin';
    });
    Route::get('/registry', function () {
        return 'Meters Registry';
    });
    Route::get('/trail', function () {
        return 'Meter Trail';
    });
});

// Production
Route::prefix('production')->group(function () {
    Route::get('/billing', function () {
        return 'Production Billing';
    });
    Route::get('/master-meters', function () {
        return 'Master Meters & Consumption Reports';
    });
    Route::get('/water-flow', function () {
        return 'Water Flow Report';
    });
});

// Billing
Route::prefix('billing')->group(function () {
    Route::get('/print', function () {
        return 'Print Bill';
    });
    Route::get('/single', function () {
        return 'Single Billing';
    });
    Route::get('/multi', function () {
        return 'Multi Billing';
    });
    Route::get('/field', function () {
        return 'Field Billing';
    });
    Route::get('/reports/bills-1', function () {
        return 'Bills Report I';
    });
    Route::get('/reports/non-water', function () {
        return 'Non-Water Bills';
    });
    Route::get('/statements/mini', function () {
        return 'Mini Statement';
    });
    Route::get('/statements/full', function () {
        return 'Full Statement';
    });
    Route::get('/reports/bills-2', function () {
        return 'Bills Report II';
    });
    Route::get('/reports/consumption', function () {
        return 'Consumption Report';
    });
    Route::get('/reports/unread-meters', function () {
        return 'Unread Water Meters';
    });
});

// Damages
Route::prefix('damages')->group(function () {
    Route::get('/', function () {
        return 'Damages';
    });
});

// Accounts
Route::prefix('accounts')->group(function () {
    Route::get('/payment-codes', function () {
        return 'Payment Codes';
    });
    Route::get('/bank-statements', function () {
        return 'Payment Uploads';
    });
    Route::get('/link-slips', function () {
        return 'Link Slips';
    });
    Route::get('/pay-notifications', function () {
        return 'Pay Notifications';
    });
    Route::get('/receipts', function () {
        return 'Receipts';
    });
    Route::get('/reports/receipts', function () {
        return 'Receipts Report';
    });
    Route::get('/reports/revenue', function () {
        return 'Accounts Report I';
    });
    Route::get('/reports/pending-balances', function () {
        return 'Pending Balances Report';
    });
    Route::get('/reports/detailed-pending', function () {
        return 'Detailed Pending Balances';
    });
    Route::get('/reports/paypoint', function () {
        return 'Paypoint Report';
    });
    Route::get('/reports/bill-payment', function () {
        return 'Bill/Payment Report';
    });
});

// SMS
Route::prefix('sms')->group(function () {
    Route::get('/billing', function () {
        return 'Billing SMS';
    });
    Route::get('/custom', function () {
        return 'Custom SMS';
    });
    Route::get('/send', function () {
        return 'Send SMS / Email';
    });
    Route::get('/view', function () {
        return 'View SMS';
    });
    Route::get('/contacts', function () {
        return 'Edit Contacts';
    });
});

// Inventory
Route::prefix('inventory')->group(function () {
    Route::get('/categories', function () {
        return 'Item Categories';
    });
    Route::get('/suppliers', function () {
        return 'Suppliers';
    });
    Route::get('/items', function () {
        return 'Inventory';
    });
    Route::get('/stock-adjustment', function () {
        return 'Stock Adjustment';
    });
    Route::get('/purchase-requests', function () {
        return 'Purchases Request';
    });
    Route::get('/quotations', function () {
        return 'Request for Quotation';
    });
    Route::get('/lpos-lsos', function () {
        return 'LPOs & LSOs';
    });
    Route::get('/goods-received', function () {
        return 'Goods Received';
    });
    Route::get('/stores-issue', function () {
        return 'Stores Issue Notes';
    });
    Route::get('/gate-pass', function () {
        return 'Gate Pass';
    });
    Route::get('/stock-card', function () {
        return 'Stock Card';
    });
});

// Mapping
Route::prefix('mapping')->group(function () {
    Route::get('/geo-map', function () {
        return 'Geo-Map';
    });
});

// Reports
Route::prefix('reports')->group(function () {
    Route::get('/graph-summary', function () {
        return 'Graph Summary';
    });
    Route::get('/refund-deposit', function () {
        return 'Refund Deposit';
    });
    Route::get('/unprocessed-notifications', function () {
        return 'Unprocessed Notifications';
    });
    Route::get('/master-distribution', function () {
        return 'Master Meters Report';
    });
    Route::get('/activities-distribution', function () {
        return 'Activities Distribution Report';
    });
    Route::get('/debtors', function () {
        return 'Debtors Report';
    });
    Route::get('/creditors', function () {
        return 'Creditors Report';
    });
    Route::get('/aging', function () {
        return 'Aging Analysis Report';
    });
    Route::get('/consumer-analysis', function () {
        return 'Consumers Analysis Report';
    });
});