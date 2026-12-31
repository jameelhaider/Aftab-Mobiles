@extends('dashboard.master2')
@section('admin_title', 'Aftab Mobiles | Dashboard')
@section('content2')
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        .am { --navy:#06132D; --royal:#0754D8; --cyan:#00BFF3; --black:#050A14; font-family:'Sora',sans-serif; color:var(--navy); background:#F2F7FD; padding:16px; border-radius:18px; }
        .am h1, .am h2 { color:var(--navy); font-weight:800; margin:0; }
        .am h2 { font-size:1.05rem; margin-bottom:14px; }
        .am-hero { display:flex; flex-wrap:wrap; gap:24px; align-items:center; justify-content:space-between; padding:28px; border-radius:22px; color:#fff; background:radial-gradient(circle at 85% 20%, #0754D8, #06132D 55%, #050A14); }
        .am-hero h1 { color:#fff; font-size:1.8rem; }
        .am-hero p { margin:6px 0 0; opacity:.85; }
        .am-big { font-size:2.4rem; font-weight:800; color:var(--cyan); }
        .am-ring { --p:0; width:150px; height:150px; border-radius:50%; display:grid; place-items:center; background:conic-gradient(var(--cyan) calc(var(--p)*1%), rgba(255,255,255,.14) 0); transition:--p 1.6s ease; }
        @property --p { syntax:'<number>'; inherits:false; initial-value:0; }
        .am-ring div { width:122px; height:122px; border-radius:50%; background:var(--navy); display:grid; place-content:center; text-align:center; font-size:.72rem; }
        .am-ring b { font-size:1.4rem; }
        .am-grid { display:grid; gap:16px; margin-top:16px; grid-template-columns:repeat(auto-fit,minmax(min(100%,210px),1fr)); }
        .am-wide { grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr)); }
        .am-card { background:#fff; border:1px solid #d6e4f7; border-radius:16px; padding:18px; min-width:0; }
        .am-stat { border-top:4px solid var(--royal); transition:transform .25s, box-shadow .25s; }
        .am-stat:hover { transform:translateY(-4px); box-shadow:0 12px 26px rgba(7,84,216,.18); border-top-color:var(--cyan); }
        .am-stat span { font-size:.8rem; color:#50607d; }
        .am-stat strong { display:block; font-size:1.4rem; margin-top:4px; }
        .am-chart { position:relative; height:280px; }
        .am-btn { background:var(--royal); color:#fff; border:0; border-radius:10px; padding:9px 18px; font-weight:600; }
        .am-btn:hover { background:var(--navy); color:#fff; }
        .am table { width:100%; margin:0; text-align:center; font-size:.85rem; }
        .am th { background:var(--navy); color:#fff; padding:10px; white-space:nowrap; }
        .am td { padding:10px; border-bottom:1px solid #e3edf9; }
        .am tbody tr:hover { background:#e8f8fe; }
        .am dialog { border:0; border-radius:16px; padding:24px; width:min(92vw,360px); }
        .am dialog::backdrop { background:rgba(5,10,20,.7); }
        @media (prefers-reduced-motion:reduce) { .am * { transition:none !important; } }
        /* Alignment: even rows, one spacing value */
        .am { display:flex; flex-direction:column; gap:16px; }
        .am > * { margin:0 !important; }
        .am-hero { padding:24px 28px; }
        .am-grid { margin:0; grid-template-columns:repeat(3,minmax(0,1fr)); align-items:stretch; }
        .am-wide { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .am-card { margin:0; display:flex; flex-direction:column; }
        .am-stat { justify-content:center; min-height:112px; }
        .am-stat strong { line-height:1.3; }
        .am-rass { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; }
        #stockSearch { max-width:320px; }
        @media (max-width:991px) { .am-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } .am-wide { grid-template-columns:minmax(0,1fr); } }
        @media (max-width:575px) { .am-grid { grid-template-columns:minmax(0,1fr); } .am-hero { justify-content:center; text-align:center; padding:20px; } }
        .am dialog[open] { position:fixed; inset:0; margin:auto !important; height:fit-content; max-height:90vh; }
    </style>

    @php
        $money = fn ($v) => 'RS.' . number_format($v);
        $periods = ['today' => 'Today', 'week' => 'This week', 'month' => 'This month', 'prevMonth' => 'Previous month', 'year' => 'This year', 'overall' => 'Overall'];
        $ring = $stats['prevMonth']['sales'] > 0 ? min(100, round($stats['month']['sales'] / $stats['prevMonth']['sales'] * 100)) : 0;
    @endphp

    <div class="am container-fluid">
        <header class="am-hero">
            <div>
                <h1>Aftab Mobiles</h1>
                <p>{{ now()->format('l, d F Y') }}</p>
                <p>Today’s sales from {{ $stats['today']['bills'] }} invoices</p>
                <div class="am-big" data-count="{{ $stats['today']['sales'] }}">{{ $money($stats['today']['sales']) }}</div>
                <p>
                    @if (is_null($growth))
                        No sales last month to compare
                    @else
                        This month is {{ $growth >= 0 ? '▲' : '▼' }} {{ abs($growth) }}% against all of last month
                    @endif
                </p>
            </div>
            <div class="am-ring" data-ring="{{ $ring }}">
                <div><b>{{ $ring }}%</b>of last month’s sales</div>
            </div>
        </header>

        <div class="am-grid">
            @foreach ([
                'Net profit this month' => $netProfit,
                'Expenses this month' => $expenses,
                'Cash to receive (' . $debtors . ' accounts)' => $totalrem,
                'Average bill this month' => $avgBill,
            ] as $label => $value)
                <div class="am-card am-stat">
                    <span>{{ $label }}</span>
                    <strong data-count="{{ round($value) }}">{{ $money($value) }}</strong>
                </div>
            @endforeach
            <div class="am-card am-stat">
                <span>Items available in stock</span>
                <strong>{{ number_format($available) }}</strong>
            </div>
            <div class="am-card am-stat">
                <span>Total Rass (purchase value)</span>
                <div class="am-rass">
                    <strong id="rassValue">RS.****</strong>
                    <button type="button" class="am-btn" id="rassBtn">Show Rass</button>
                </div>
            </div>
        </div>

        <dialog id="rassDialog">
            <h2>Enter your login password</h2>
            <form id="rassForm">
                <input type="password" id="rassPass" class="form-control mb-2" autocomplete="current-password" required>
                <div class="text-danger small mb-2" id="rassError" role="alert"></div>
                <button class="am-btn">Show Rass</button>
                <button type="button" class="btn btn-link" id="rassCancel">Cancel</button>
            </form>
        </dialog>

        <div class="am-grid">
            @foreach ($periods as $key => $label)
                <div class="am-card am-stat">
                    <span>{{ $label }} ({{ $stats[$key]['bills'] }} invoices)</span>
                    <strong data-count="{{ $stats[$key]['sales'] }}">{{ $money($stats[$key]['sales']) }}</strong>
                    <span>Profit {{ $money($stats[$key]['profit']) }}</span>
                </div>
            @endforeach
        </div>

        <div class="am-grid am-wide">
            <div class="am-card"><h2>Last 7 days</h2><div class="am-chart"><canvas id="trendChart"></canvas></div></div>
            <div class="am-card"><h2>Sales and profit by period</h2><div class="am-chart"><canvas id="periodChart"></canvas></div></div>
            <div class="am-card"><h2>Expenses and profit this month</h2><div class="am-chart"><canvas id="expenseChart"></canvas></div></div>
            <div class="am-card"><h2>iPhone PTA status</h2><div class="am-chart"><canvas id="ptaChart"></canvas></div></div>
        </div>

        <div class="am-card mt-3">
            <h2>Recent invoices</h2>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Invoice</th><th>Date</th><th>Bill</th><th>Profit</th></tr></thead>
                    <tbody>
                        @forelse ($recent as $inv)
                            <tr>
                                <td>#{{ $inv->id }}</td>
                                <td>{{ \Carbon\Carbon::parse($inv->sold_date)->format('d M Y') }}</td>
                                <td>{{ $money($inv->total_bill) }}</td>
                                <td>{{ $money($inv->profit) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No invoices yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="am-card mt-3">
            <h2>Available iPhone stock</h2>
            <input type="search" id="stockSearch" class="form-control mb-3" placeholder="Search model">
            <div class="table-responsive">
                <table>
                    <thead><tr><th>#</th><th>Model</th><th>Total</th><th>Approved</th><th>Not approved</th><th>4 months left</th><th>2 months left</th></tr></thead>
                    <tbody id="stockBody">
                        @forelse ($iphonedata as $iphone)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $iphone->model_name }}</td>
                                <td>{{ $iphone->total_iphone }}</td>
                                <td class="fw-bold text-success">{{ $iphone->total_approved }}</td>
                                <td class="fw-bold text-danger">{{ $iphone->total_not_approved }}</td>
                                <td>{{ $iphone->total_four_rem }}</td>
                                <td>{{ $iphone->total_two_rem }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7">No iPhone stock available</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
    (() => {
        const stats = @json($stats);
        const trend = @json($trend);
        const phones = @json($iphonedata);
        const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
        const money = n => 'RS.' + Math.round(n).toLocaleString('en-US');
        const $ = id => document.getElementById(id);

        // Count-up numbers and progress ring
        if (!still) document.querySelectorAll('[data-count]').forEach(el => {
            const end = Number(el.dataset.count), start = performance.now();
            const step = now => {
                const t = Math.min((now - start) / 1400, 1);
                el.textContent = money(end * (1 - Math.pow(1 - t, 3)));
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        });
        const ring = document.querySelector('.am-ring');
        setTimeout(() => ring.style.setProperty('--p', ring.dataset.ring), 100);

        // Charts in logo colors
        const blue = '#0754D8', cyan = '#00BFF3', navy = '#06132D';
        const draw = (id, type, labels, datasets) => new Chart($(id), {
            type, data: { labels, datasets },
            options: { responsive: true, maintainAspectRatio: false, animation: still ? false : { duration: 1400 } }
        });
        const keys = ['today', 'week', 'month', 'year', 'overall'];

        draw('trendChart', 'line', trend.labels, [
            { label: 'Sales', data: trend.sales, borderColor: blue, backgroundColor: 'rgba(7,84,216,.12)', fill: true, tension: .35 },
            { label: 'Profit', data: trend.profit, borderColor: cyan, backgroundColor: cyan, tension: .35 }
        ]);
        draw('periodChart', 'bar', ['Today', 'Week', 'Month', 'Year', 'Overall'], [
            { label: 'Sales', data: keys.map(k => stats[k].sales), backgroundColor: blue, borderRadius: 6 },
            { label: 'Profit', data: keys.map(k => stats[k].profit), backgroundColor: cyan, borderRadius: 6 }
        ]);
        draw('expenseChart', 'doughnut', ['Expenses', 'Gross profit'], [
            { data: [{{ $expenses }}, Math.max(stats.month.profit, 0)], backgroundColor: [navy, cyan] }
        ]);
        const sum = k => phones.reduce((a, p) => a + Number(p[k]), 0);
        draw('ptaChart', 'doughnut', ['Approved', 'Not approved', '4 months left', '2 months left'], [
            { data: ['total_approved', 'total_not_approved', 'total_four_rem', 'total_two_rem'].map(sum), backgroundColor: [blue, navy, cyan, '#8FB8F5'] }
        ]);

        // Stock search
        $('stockSearch').addEventListener('input', e => {
            const q = e.target.value.toLowerCase();
            document.querySelectorAll('#stockBody tr').forEach(r => r.hidden = !r.textContent.toLowerCase().includes(q));
        });

        // Total Rass
        const dialog = $('rassDialog');
        const hide = () => { $('rassValue').textContent = 'RS.****'; $('rassBtn').textContent = 'Show Rass'; };
        $('rassBtn').onclick = () => {
            if ($('rassBtn').textContent === 'Hide Rass') return hide();
            $('rassForm').reset();
            $('rassError').textContent = '';
            dialog.showModal();
        };
        $('rassCancel').onclick = () => dialog.close();
        $('rassForm').onsubmit = async e => {
            e.preventDefault();
            try {
                const res = await fetch(@json(route('admin.rass')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                    body: JSON.stringify({ password: $('rassPass').value })
                });
                if (!res.ok) {
                    $('rassError').textContent = res.status === 422 ? 'Incorrect password' : res.status === 429 ? 'Too many tries. Wait one minute.' : 'Could not load. Refresh the page.';
                    return;
                }
                $('rassValue').textContent = money((await res.json()).total);
                $('rassBtn').textContent = 'Hide Rass';
                dialog.close();
            } catch (err) {
                $('rassError').textContent = 'Network error. Try again.';
            }
        };
    })();
    </script>
@endsection
