<?php

use App\Http\Controllers\AccountsController;
use App\Http\Controllers\CashReceivedController;
use App\Http\Controllers\CloseMonthController;
use App\Http\Controllers\DealersController;
use App\Http\Controllers\ExpensesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\StocksController;
use App\Mail\DatabaseBackupMail;
use App\Models\CloseMonths;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;





/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/









Route::get('admin/generate-pdf', function () {

    if (Gate::allows('is_admin')) {
        $types = DB::table('types')->where('type', 'parts')->get();
        $accounts = DB::table('accounts')->orderby('created_at', 'asc')->get();
        $partscompanies = DB::table('companies')->where('type', 'parts')->get();
        $toolscompanies = DB::table('companies')->where('type', 'tools')->get();
        return view('generatepdf', compact('types', 'partscompanies', 'toolscompanies', 'accounts'));
    } else {
        return abort(401);
    }
})->name('index.generate.pdf');



Route::get('/send-database-backup', function () {
    $date = Carbon::now()->format('d_M_y_h_i_A');
    $filename = "Backup_Aftab_Mobiles_$date.sql";
    $tables = DB::select('SHOW TABLES');
    $tableNames = array_map('current', $tables);
    $sql = '';

    foreach ($tableNames as $table) {
        $createTableQuery = DB::select("SHOW CREATE TABLE `$table`");
        $sql .= $createTableQuery[0]->{'Create Table'} . ";\n\n";
        $rows = DB::table($table)->get();
        foreach ($rows as $row) {
            $values = array_map(function ($value) {
                return DB::connection()->getPdo()->quote($value);
            }, (array) $row);

            $sql .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
        }
        $sql .= "\n\n";
    }
    Mail::to(['jameelhaider047@gmail.com','riazahmed8180@gmail.com'])
        ->send(new DatabaseBackupMail($sql, $filename));
    return redirect()->back()->with('success', 'Database backup sent to email successfully.');
})->name('send.database.backup');


Route::get('/start-month', function () {
    $currentMonth = Carbon::now()->format('Y-m');
    $existingEntry = CloseMonths::where('month', $currentMonth)->first();
    if ($existingEntry) {
        return response()->json(['error' => 'Already Started'], 400);
    }
    $closeMonth = new CloseMonths();
    $closeMonth->month = $currentMonth;
    $closeMonth->save();
    return response()->json(['message' => 'Month Start Successfully', 'month' => $currentMonth]);
})->name('cronjob.startmonth');


Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return redirect('/admin');
    });
    Route::get('/logout', function () {
        Auth::logout();
        return redirect('/admin');
    });


    Route::get('/export-database', function () {
        $date = Carbon::now()->format('d_M_y_h_i_A');
        $filename = "Backup_Aftab_Mobiles_$date.sql";
        $tables = DB::select('SHOW TABLES');
        $tableNames = array_map('current', $tables);
        $sql = '';

        foreach ($tableNames as $table) {
            $createTableQuery = DB::select("SHOW CREATE TABLE `$table`");
            $sql .= $createTableQuery[0]->{'Create Table'} . ";\n\n";
            $rows = DB::table($table)->get();
            foreach ($rows as $row) {
                $values = array_map(function ($value) {
                    return DB::connection()->getPdo()->quote($value);
                }, (array) $row);

                $sql .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
            }
            $sql .= "\n\n";
        }

        return Response::make($sql, 200, [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    })->name('export.database');










    Route::group(['prefix' => 'admin'], function () {
        Route::get('/change-password', [HomeController::class, 'changepassword'])->name("change.password");
        Route::post('/update-password', [HomeController::class, 'updatepassword'])->name("update.password");


        // Route::get('/', function () {
        //     if (Gate::allows('is_admin')) {
        //         $iphonedata = DB::table('stocks')
        //             ->select(
        //                 'model_name',
        //                 DB::raw('COUNT(*) as total_iphone'),
        //                 DB::raw("SUM(CASE WHEN pta_status = 'Official Approved' THEN 1 ELSE 0 END) as total_approved"),
        //                 DB::raw("SUM(CASE WHEN pta_status = 'Not Approved' THEN 1 ELSE 0 END) as total_not_approved"),
        //                 DB::raw("SUM(CASE WHEN pta_status = 'Not Approved (4 months remaining)' THEN 1 ELSE 0 END) as total_four_rem"),
        //                 DB::raw("SUM(CASE WHEN pta_status = 'Not Approved (2 months remaining)' THEN 1 ELSE 0 END) as total_two_rem")
        //             )
        //             ->where('status', 'Available')
        //             ->where('type', 'apple')
        //             ->groupBy('model_name')
        //             ->get();



        //         // Revenues
        //         $today = Carbon::today();
        //         $startOfWeek = Carbon::now()->startOfWeek();
        //         $startOfMonth = Carbon::now()->startOfMonth();
        //         $endOfMonth = Carbon::now()->endOfMonth();
        //         $endOfWeek = Carbon::now()->endOfWeek();
        //         $startOfYear = Carbon::now()->startOfYear();
        //         $endOfYear = Carbon::now()->endOfYear();
        //         // $startOfPreviousMonth = Carbon::now()->subMonth()->startOfMonth();
        //         // $endOfPreviousMonth = Carbon::now()->subMonth()->endOfMonth();

        //          $previousMonth = Carbon::now()->subMonthNoOverflow();
        //         $startOfPreviousMonth = $previousMonth->copy()->startOfMonth();
        //         $endOfPreviousMonth = $previousMonth->copy()->endOfMonth();

        //         $todayRevenue = DB::table('invoices')
        //             ->whereDate('sold_date', $today)
        //             ->sum('profit');
        //         $thisWeekRevenue = DB::table('invoices')
        //             ->whereBetween('sold_date', [$startOfWeek, $endOfWeek])
        //             ->sum('profit');
        //         $thisMonthRevenue = DB::table('invoices')
        //             ->whereBetween('sold_date', [$startOfMonth, $endOfMonth])
        //             ->sum('profit');
        //         $thisYearRevenue = DB::table('invoices')
        //             ->whereBetween('sold_date', [$startOfYear, $endOfYear])
        //             ->sum('profit');
        //         $overallRevenue = DB::table('invoices')
        //             ->sum('profit');
        //         $previousMonthRevenue = DB::table('invoices')
        //             ->whereBetween('sold_date', [$startOfPreviousMonth, $endOfPreviousMonth])
        //             ->sum('profit');
        //         $totalExpensesthismonth = DB::table('expenses')
        //             ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
        //             ->sum('ammount');
        //         $totalProfitthismonthAfterExpenses = $thisMonthRevenue - $totalExpensesthismonth;

        //         $totalrass = DB::table('stocks')
        //             ->where('status', 'Available')
        //             ->sum('purchase');
        //         $totaltodaysales = DB::table('invoices')
        //             ->whereDate('sold_date', $today)
        //             ->sum('total_bill');
        //         $totalthisweeksales = DB::table('invoices')
        //             ->whereBetween('sold_date', [$startOfWeek, $endOfWeek])
        //             ->sum('total_bill');
        //         $totalthismonthsales = DB::table('invoices')
        //             ->whereBetween('sold_date', [$startOfMonth, $endOfMonth])
        //             ->sum('total_bill');
        //         $totalprevmonthsales = DB::table('invoices')
        //             ->whereBetween('sold_date', [$startOfPreviousMonth, $endOfPreviousMonth])
        //             ->sum('total_bill');
        //         $totalthisyearsales = DB::table('invoices')
        //             ->whereBetween('sold_date', [$startOfYear, $endOfYear])
        //             ->sum('total_bill');
        //         $totaloverallsales = DB::table('invoices')
        //             ->sum('total_bill');
        //         $totalrem = DB::table('accounts')
        //             ->where('prev_balance', '>', 0)
        //             ->sum('prev_balance');
        //         return view('admin', compact(
        //             'todayRevenue',
        //             'thisWeekRevenue',
        //             'thisYearRevenue',
        //             'overallRevenue',
        //             'iphonedata',
        //             'thisMonthRevenue',
        //             'totalExpensesthismonth',
        //             'previousMonthRevenue',
        //             'totalrass',
        //             'totalProfitthismonthAfterExpenses',
        //             'totaltodaysales',
        //             'totalthisweeksales',
        //             'totalthismonthsales',
        //             'totalprevmonthsales',
        //             'totalthisyearsales',
        //             'totaloverallsales',
        //             'totalrem'
        //         ));
        //     } else {
        //         return abort(401);
        //     }
        // });



Route::get('/', function () {
    abort_unless(Gate::allows('is_admin'), 401);

    $now = Carbon::now();
    $prev = $now->copy()->subMonthNoOverflow();
    $month = [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()];

    $ranges = [
        'today'     => [$now, $now],
        'week'      => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
        'month'     => $month,
        'prevMonth' => [$prev->copy()->startOfMonth(), $prev->copy()->endOfMonth()],
        'year'      => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
        'overall'   => null,
    ];

    // Sales, profit and invoice count for every period
    $stats = [];
    foreach ($ranges as $key => $range) {
        $row = DB::table('invoices')
            ->when($range, fn ($q) => $q
                ->whereDate('sold_date', '>=', $range[0]->toDateString())
                ->whereDate('sold_date', '<=', $range[1]->toDateString()))
            ->selectRaw('COALESCE(SUM(total_bill),0) sales, COALESCE(SUM(profit),0) profit, COUNT(*) bills')
            ->first();

        $stats[$key] = ['sales' => (float) $row->sales, 'profit' => (float) $row->profit, 'bills' => (int) $row->bills];
    }

    $expenses = (float) DB::table('expenses')->whereBetween('created_at', $month)->sum('ammount');
    $netProfit = $stats['month']['profit'] - $expenses;
    $avgBill = $stats['month']['bills'] ? $stats['month']['sales'] / $stats['month']['bills'] : 0;
    $growth = $stats['prevMonth']['sales'] > 0
        ? round(($stats['month']['sales'] - $stats['prevMonth']['sales']) / $stats['prevMonth']['sales'] * 100, 1)
        : null;

    // Last 7 days trend
    $daily = DB::table('invoices')
        ->whereDate('sold_date', '>=', $now->copy()->subDays(6)->toDateString())
        ->whereDate('sold_date', '<=', $now->toDateString())
        ->selectRaw('DATE(sold_date) d, SUM(total_bill) sales, SUM(profit) profit')
        ->groupByRaw('DATE(sold_date)')
        ->get()->keyBy('d');

    $trend = ['labels' => [], 'sales' => [], 'profit' => []];
    for ($i = 6; $i >= 0; $i--) {
        $day = $now->copy()->subDays($i);
        $row = $daily->get($day->toDateString());
        $trend['labels'][] = $day->format('D d');
        $trend['sales'][] = (float) ($row->sales ?? 0);
        $trend['profit'][] = (float) ($row->profit ?? 0);
    }

    $iphonedata = DB::table('stocks')
        ->select('model_name', DB::raw('COUNT(*) as total_iphone'),
            DB::raw("SUM(CASE WHEN pta_status = 'Official Approved' THEN 1 ELSE 0 END) as total_approved"),
            DB::raw("SUM(CASE WHEN pta_status = 'Not Approved' THEN 1 ELSE 0 END) as total_not_approved"),
            DB::raw("SUM(CASE WHEN pta_status = 'Not Approved (4 months remaining)' THEN 1 ELSE 0 END) as total_four_rem"),
            DB::raw("SUM(CASE WHEN pta_status = 'Not Approved (2 months remaining)' THEN 1 ELSE 0 END) as total_two_rem"))
        ->where('status', 'Available')
        ->where('type', 'apple')
        ->groupBy('model_name')
        ->orderByDesc('total_iphone')
        ->get();

    $available = DB::table('stocks')->where('status', 'Available')->count();
    $totalrem = (float) DB::table('accounts')->where('prev_balance', '>', 0)->sum('prev_balance');
    $debtors = DB::table('accounts')->where('prev_balance', '>', 0)->count();
    $recent = DB::table('invoices')->select('id', 'sold_date', 'total_bill', 'profit')
        ->orderByDesc('sold_date')->orderByDesc('id')->limit(6)->get();

    return view('admin', compact('stats', 'expenses', 'netProfit', 'avgBill', 'growth',
        'trend', 'iphonedata', 'available', 'totalrem', 'debtors', 'recent'));
});


Route::post('/dashboard/rass', function (Request $request) {
    abort_unless(Gate::allows('is_admin'), 401);
    $request->validate(['password' => 'required|string']);

    $rassPassword = (string) config('app.rass_password');

    if ($rassPassword === '' || ! hash_equals($rassPassword, $request->password)) {
        return response()->json(['message' => 'Incorrect password'], 422);
    }

    return response()->json([
        'total' => (float) DB::table('stocks')->where('status', 'Available')->sum('purchase'),
    ]);
})->middleware('throttle:5,1')->name('admin.rass');





        Route::post('/stock/markAsSold', [StocksController::class, 'markassold'])->name('stock.markAsSold');
        Route::get('/stock/returned/{id}/invoice/{invoice_id}', [StocksController::class, 'returned'])->name('stock.returned');

        //Invoices
        Route::group(['prefix' => 'invoices'], function () {
            Route::get('/view/{id}', [InvoicesController::class, 'view'])->name("invoice.view");
            //index
            Route::get('/{type}', [InvoicesController::class, 'index'])->name("invoices.index");
        });


        Route::group(['prefix' => 'check-model'], function () {
            //index
            Route::get('/', [HomeController::class, 'checkmodel'])->name("checkmodel.index");
        });

        //Stocks
        Route::group(['prefix' => 'stocks'], function () {
            //CRUD
            Route::post('/submit', [StocksController::class, 'submit'])->name("submit.stock");
            Route::get('/create/{type}', [StocksController::class, 'create'])->name("create.stock");
            Route::get('/edit/{type}/{id}', [StocksController::class, 'edit'])->name("stock.edit");
            Route::get('/view/{id}', [StocksController::class, 'view'])->name("stock.view");
            Route::post('/update/{id}', [StocksController::class, 'update'])->name("update.stock");
            Route::get('/delete/{id}', [StocksController::class, 'delete'])->name("stock.delete");
            Route::get('/{type}', [StocksController::class, 'index'])->name("stock.index");
            // view
            Route::get('/{id}/view', [StocksController::class, 'view'])->name("stock.view");
        });


        //accounts
        Route::group(['prefix' => 'accounts'], function () {
            //CRUD
            Route::post('/submit', [AccountsController::class, 'submit'])->name("submit.account");
            Route::get('/create', [AccountsController::class, 'create'])->name("create.account");
            Route::get('/edit/{id}', [AccountsController::class, 'edit'])->name("account.edit");
            Route::post('/update/{id}', [AccountsController::class, 'update'])->name("update.account");
            //index
            Route::get('/', [AccountsController::class, 'index'])->name("index.account");

            Route::get('/{id}/ledger', [AccountsController::class, 'ledger'])->name("account.ledger");
            Route::get('/{id}/details', [AccountsController::class, 'details'])->name("account.details");
        });


        //cash received
        Route::group(['prefix' => 'cash-received'], function () {
            //CRUD
            Route::post('/submit', [CashReceivedController::class, 'submit'])->name("submit.cash");
            Route::get('/create', [CashReceivedController::class, 'create'])->name("create.cash");
            Route::get('/edit/{id}', [CashReceivedController::class, 'edit'])->name("cash.edit");
            Route::get('/delete/{id}', [CashReceivedController::class, 'delete'])->name("cash.delete");
            Route::get('/view/receipt/{id}', [CashReceivedController::class, 'viewreceipt'])->name("cash.view.receipt");
            Route::post('/update/{id}', [CashReceivedController::class, 'update'])->name("update.cash");
            //index
            Route::get('/', [CashReceivedController::class, 'index'])->name("index.cash");
        });

        //dealers
        Route::group(['prefix' => 'dealers'], function () {
            //CRUD
            Route::post('/submit', [DealersController::class, 'submit'])->name("submit.dealer");
            Route::get('/create', [DealersController::class, 'create'])->name("create.dealer");
            Route::get('/edit/{id}', [DealersController::class, 'edit'])->name("dealer.edit");
            Route::post('/update/{id}', [DealersController::class, 'update'])->name("update.dealer");
            Route::get('/delete/{id}', [DealersController::class, 'delete'])->name("dealer.delete");
            //index
            Route::get('/', [DealersController::class, 'index'])->name("index.dealer");
        });


        //closemonth
        Route::group(['prefix' => 'close-month'], function () {
            //CRUD
            Route::post('/submit', [CloseMonthController::class, 'submit'])->name("submit.closemonth");
            Route::get('/create', [CloseMonthController::class, 'create'])->name("create.closemonth");
            Route::post('/update/{id}', [CloseMonthController::class, 'update'])->name("update.closemonth");
            //index
            Route::get('/', [CloseMonthController::class, 'index'])->name("index.closemonth");
            Route::post('/submit/expence', [ExpensesController::class, 'submit'])->name("expense.submit");
            Route::get('/view/{month_id}', [ExpensesController::class, 'view'])->name("expense.view");
            Route::get('/delete/expense/{id}', [ExpensesController::class, 'delete'])->name("expense.delete");
        });


        //profits
        Route::group(['prefix' => 'profit-stats'], function () {
            Route::get('/', [ExpensesController::class, 'stats'])->name("stats.profit");
        });
    });
});



Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
