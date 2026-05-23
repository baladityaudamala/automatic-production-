@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Production Command')
@section('page-subtitle', 'Live Operations Overview')

@section('header-actions')
<div class="flex items-center gap-4">
  <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 border border-white/10">
    <span class="live-dot"></span>
    <span class="text-xs font-semibold text-slate-400">Live</span>
  </div>
  <div class="relative">
    <button id="notification-toggle" type="button" class="btn-icon" aria-expanded="false" aria-label="Notifications">
      <svg class="w-5 h-5 text-slate-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
      @if($notifications->count())
      <span class="notification-badge">{{ $notifications->count() }}</span>
      @endif
    </button>
    <div id="notification-dropdown" class="notification-dropdown hidden w-80 bg-slate-950/95 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl py-3 text-sm text-slate-200">
      <div class="px-4 pb-3 border-b border-white/10">
        <div class="flex items-center justify-between gap-3">
          <div>
            <div class="text-xs uppercase tracking-[0.24em] text-slate-500 font-semibold">Notifications</div>
            <div class="text-sm font-semibold text-white">{{ $notifications->count() }} new alerts</div>
          </div>
          <a href="{{ route('orders.index') }}" class="text-xs text-teal hover:text-white">View all</a>
        </div>
      </div>
      <div class="max-h-72 overflow-y-auto py-2">
        @foreach($notifications as $notification)
        <a href="{{ $notification['url'] }}" class="block px-4 py-3 hover:bg-white/5 transition-colors rounded-2xl">
          <div class="text-sm leading-6">{{ $notification['message'] }}</div>
          <div class="text-[11px] text-slate-500 mt-1">{{ $notification['time'] }}</div>
        </a>
        @endforeach
      </div>
    </div>
  </div>
  @if(auth()->user()->isManager())
  <form method="POST" action="{{ route('scheduler.run') }}">
    @csrf
    <button type="submit" class="btn-primary">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
      Run Scheduler
    </button>
  </form>
  @endif
</div>
@endsection

@push('styles')
<style>
  .dashboard-shell { display: flex; flex-direction: column; gap: 1.25rem; }
  .dashboard-hero { position: relative; overflow: hidden; border-radius: 1.75rem; padding: 2rem; background: linear-gradient(135deg, rgba(8,11,20,0.98), rgba(15,23,42,0.86)), linear-gradient(135deg, rgba(45,212,191,0.18), rgba(167,139,250,0.08)); border: 1px solid rgba(255,255,255,0.08); }
  .dashboard-hero::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at top left, rgba(45,212,191,0.26), transparent 24%), radial-gradient(circle at bottom right, rgba(167,139,250,0.2), transparent 18%); pointer-events: none; }
  .dashboard-hero > * { position: relative; z-index: 1; }
  .dashboard-hero .hero-ambient { position: absolute; inset: auto auto -35px -35px; width: 180px; height: 180px; border-radius: 999px; background: radial-gradient(circle, rgba(45,212,191,0.15), transparent 65%); filter: blur(2px); }
  .hero-chip { display: inline-flex; align-items: center; gap: 0.6rem; padding: 0.55rem 0.9rem; border-radius: 999px; border: 1px solid rgba(255,255,255,0.08); background: rgba(255,255,255,0.03); color: #cbd5e1; font-size: 0.78rem; font-weight: 600; }
  .hero-chip .dot { width: 0.65rem; height: 0.65rem; border-radius: 999px; background: #34d399; box-shadow: 0 0 12px rgba(52,211,153,0.8); }
  .hero-kpi-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.85rem; }
  .hero-kpi { padding: 0.9rem 1rem; border-radius: 1rem; border: 1px solid rgba(255,255,255,0.08); background: rgba(255,255,255,0.03); }
  .hero-kpi-label { display: block; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; margin-bottom: 0.35rem; }
  .hero-kpi-value { font-size: 1.2rem; font-weight: 800; color: #f8fafc; }
  .focus-panel { padding: 1rem 1.1rem; border-radius: 1.2rem; background: rgba(15,23,42,0.68); border: 1px solid rgba(255,255,255,0.07); }
  .focus-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; }
  .focus-value { font-size: 1.4rem; font-weight: 800; color: #f8fafc; }
  .mini-progress { height: 6px; border-radius: 999px; background: rgba(255,255,255,0.06); overflow: hidden; }
  .mini-progress > span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, var(--c-teal), var(--c-violet)); }
  .alert-stack { display: flex; flex-direction: column; gap: 0.8rem; }
  .alert-item { display: flex; justify-content: space-between; gap: 1rem; padding: 0.9rem 1rem; border-radius: 1rem; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); }
  .alert-item strong { display: block; color: #f8fafc; font-size: 0.96rem; margin-bottom: 0.2rem; }
  .alert-item span { color: #94a3b8; font-size: 0.8rem; }
  .section-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; margin-bottom: 0.35rem; }
  .section-title { font-size: 1.1rem; font-weight: 800; color: #f8fafc; }
  .notification-badge { position: absolute; top: 8px; right: 8px; min-width: 18px; height: 18px; border-radius: 999px; background: #2dd4bf; color: #0f172a; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; padding: 0 5px; }
  .notification-dropdown { z-index: 50; }
  @media (max-width: 1024px) { .hero-kpi-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="dashboard-shell">
  <section class="dashboard-hero fade-up">
    <div class="hero-ambient"></div>
    <div class="grid lg:grid-cols-[1.1fr,0.9fr] gap-8 items-center">
      <div>
        <div class="hero-chip mb-4">
          <span class="dot"></span>
          Live production telemetry • Updated {{ now()->format('H:i') }}
        </div>
        <div class="section-label">Production Command</div>
        <h2 class="text-3xl lg:text-4xl font-extrabold text-white leading-tight mb-3">Keep the floor moving with <span class="gradient-text">clarity and momentum.</span></h2>
        <p class="text-slate-300 max-w-2xl leading-7 mb-6">Track orders, machine health, staffing, and live alerts from one calm control surface designed for fast decisions.</p>
        <div class="flex flex-wrap gap-3 mb-6">
          <a href="{{ route('orders.index') }}" class="btn-primary">Review Orders</a>
          <a href="{{ route('attendance.dashboard') }}" class="btn-ghost">Attendance Pulse</a>
          @if(auth()->user()->isManager())
            <a href="{{ route('machines.index') }}" class="btn-ghost">Asset Fleet</a>
          @endif
        </div>
        <div class="hero-kpi-grid">
          <div class="hero-kpi">
            <span class="hero-kpi-label">Total Orders</span>
            <div class="hero-kpi-value">{{ $stats['total_orders'] }}</div>
          </div>
          <div class="hero-kpi">
            <span class="hero-kpi-label">Production Trend</span>
            <div class="hero-kpi-value">+{{ collect($productionTrends)->avg('count') ? round(collect($productionTrends)->avg('count') / max(1, $stats['total_orders']) * 100) : 0 }}%</div>
          </div>
          <div class="hero-kpi">
            <span class="hero-kpi-label">Active Machines</span>
            <div class="hero-kpi-value">{{ $stats['active_machines'] }}/{{ $stats['total_machines'] }}</div>
          </div>
        </div>
      </div>

      <div class="grid gap-3">
        <div class="focus-panel">
          <div class="flex items-center justify-between mb-3">
            <div>
              <div class="focus-label">Floor Health</div>
              <div class="focus-value">{{ $stats['active_machines'] }} live</div>
            </div>
            <span class="badge badge-teal">Operational</span>
          </div>
          <div class="mini-progress mb-3"><span style="width: {{ $stats['active_machines'] ? min(100, ($stats['active_machines'] / max(1, $stats['total_machines'])) * 100) : 0 }}%"></span></div>
          <div class="text-xs text-slate-300">{{ $stats['total_machines'] - $stats['active_machines'] }} assets need attention or are offline.</div>
        </div>

        <div class="focus-panel">
          <div class="flex items-center justify-between mb-3">
            <div>
              <div class="focus-label">Priority Load</div>
              <div class="focus-value">{{ $stats['pending_orders'] + $stats['scheduled_orders'] + $stats['in_progress_orders'] }}</div>
            </div>
            <span class="badge badge-violet">In motion</span>
          </div>
          <div class="grid grid-cols-3 gap-2 text-center">
            <div>
              <div class="text-lg font-bold text-white">{{ $stats['pending_orders'] }}</div>
              <div class="text-[11px] text-slate-400">Pending</div>
            </div>
            <div>
              <div class="text-lg font-bold text-white">{{ $stats['scheduled_orders'] }}</div>
              <div class="text-[11px] text-slate-400">Scheduled</div>
            </div>
            <div>
              <div class="text-lg font-bold text-white">{{ $stats['in_progress_orders'] }}</div>
              <div class="text-[11px] text-slate-400">Running</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="grid grid-cols-2 xl:grid-cols-4 gap-5 stagger">
    <div class="stat-card fade-up">
      <div>
        <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-2">Orders</div>
        <div class="text-4xl font-bold text-white leading-none">{{ $stats['total_orders'] }}</div>
        <div class="text-xs text-slate-400 mt-2">All-time production volume</div>
      </div>
      <div class="stat-icon" style="background:rgba(45,212,191,0.12); border:1px solid rgba(45,212,191,0.2);">
        <svg class="w-6 h-6 text-teal" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
      </div>
    </div>

    <div class="stat-card fade-up">
      <div>
        <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-2">In Progress</div>
        <div class="text-4xl font-bold text-white leading-none">{{ $stats['in_progress_orders'] }}</div>
        <div class="text-xs text-emerald-300 mt-2">Active on the floor</div>
      </div>
      <div class="stat-icon" style="background:rgba(167,139,250,0.12); border:1px solid rgba(167,139,250,0.2);">
        <svg class="w-6 h-6 text-violet" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
      </div>
    </div>

    <div class="stat-card fade-up">
      <div>
        <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-2">Active Machines</div>
        <div class="text-4xl font-bold text-white leading-none">{{ $stats['active_machines'] }}</div>
        <div class="text-xs text-slate-400 mt-2">Operational right now</div>
      </div>
      <div class="stat-icon" style="background:rgba(251,191,36,0.12); border:1px solid rgba(251,191,36,0.2);">
        <svg class="w-6 h-6 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
      </div>
    </div>

    <div class="stat-card fade-up">
      <div>
        <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wide mb-2">Overdue</div>
        <div class="text-4xl font-bold leading-none {{ $stats['overdue_orders'] > 0 ? 'text-rose-400' : 'text-white' }}">{{ $stats['overdue_orders'] }}</div>
        <div class="text-xs mt-2 {{ $stats['overdue_orders'] > 0 ? 'text-rose-300' : 'text-emerald-300' }}">{{ $stats['overdue_orders'] > 0 ? 'Needs attention' : 'All on track' }}</div>
      </div>
      <div class="stat-icon" style="background:rgba(251,113,133,0.12); border:1px solid rgba(251,113,133,0.2);">
        <svg class="w-6 h-6 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
      </div>
    </div>
  </section>

  <section class="grid xl:grid-cols-[1.2fr,0.8fr] gap-5">
    <div class="card fade-up">
      <div class="card-body-lg">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="section-label">Weekly performance</div>
            <div class="section-title">Production Volume</div>
          </div>
          <div class="hero-chip"><span class="dot"></span>Live trend</div>
        </div>
        <div id="chart-trend" class="chart-wrap"></div>
        <div class="grid sm:grid-cols-3 gap-3 mt-5">
          <div class="focus-panel">
            <div class="focus-label">Peak Day</div>
            <div class="focus-value text-xl">{{ collect($productionTrends)->sortByDesc('count')->first()['date'] ?? '—' }}</div>
          </div>
          <div class="focus-panel">
            <div class="focus-label">Total This Week</div>
            <div class="focus-value text-xl">{{ collect($productionTrends)->sum('count') }}</div>
          </div>
          <div class="focus-panel">
            <div class="focus-label">Avg / Day</div>
            <div class="focus-value text-xl">{{ collect($productionTrends)->avg('count') ? round(collect($productionTrends)->avg('count')) : 0 }}</div>
          </div>
        </div>
      </div>
    </div>

    <div class="space-y-5">
      <div class="card fade-up">
        <div class="card-body-lg">
          <div class="section-label">Machine health</div>
          <div class="section-title mb-4">Fleet Snapshot</div>
          <div id="chart-fleet" class="chart-wrap"></div>
          <div class="mt-4 space-y-3">
            @foreach($machineUtilization->take(4) as $machine)
              <div>
                <div class="flex items-center justify-between text-sm mb-1">
                  <span class="text-slate-200">{{ $machine->name }}</span>
                  <span class="font-semibold text-teal">{{ $machine->health_score }}%</span>
                </div>
                <div class="mini-progress"><span style="width: {{ $machine->health_score }}%"></span></div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <div class="card fade-up">
        <div class="card-body-lg">
          <div class="section-label">Today’s floor plan</div>
          <div class="section-title mb-4">Upcoming Schedules</div>
          <div class="alert-stack">
            @forelse($todaySchedules->take(4) as $schedule)
              <div class="alert-item">
                <div>
                  <strong>{{ optional($schedule->productionOrder)->order_number ?? 'Schedule' }}</strong>
                  <span>{{ optional($schedule->machine)->name ?? 'Machine pending' }} • {{ $schedule->start_time->format('g:i A') }} ? {{ $schedule->end_time->format('g:i A') }}</span>
                </div>
                <span class="badge badge-gold">{{ ucfirst($schedule->status ?? 'scheduled') }}</span>
              </div>
            @empty
              <div class="alert-item">
                <div>
                  <strong>No schedules for today</strong>
                  <span>Use the scheduler or check in later for new production runs.</span>
                </div>
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="grid xl:grid-cols-[0.9fr,1.1fr] gap-5">
    <div class="card fade-up">
      <div class="card-body-lg">
        <div class="flex items-center justify-between mb-4">
          <div>
            <div class="section-label">Live spotlight</div>
            <div class="section-title">Alerts & Activity</div>
          </div>
          <span class="badge badge-green">Updated now</span>
        </div>
        <div class="alert-stack">
          @foreach($notifications->take(5) as $notification)
            <a href="{{ $notification['url'] }}" class="alert-item hover:border-teal/30 transition-all">
              <div>
                <strong>{{ $notification['message'] }}</strong>
                <span>{{ $notification['time'] }}</span>
              </div>
              <svg class="w-4 h-4 text-slate-400 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
          @endforeach
        </div>
      </div>
    </div>

    <div class="card fade-up">
      <div class="flex items-center justify-between px-8 py-5 border-b border-white/5">
        <div>
          <div class="section-label">Current Queue</div>
          <div class="section-title">Priority Orders</div>
        </div>
        <a href="{{ route('orders.index') }}" class="btn-ghost text-sm">View all</a>
      </div>
      <div class="overflow-x-auto">
        <table class="data-table">
          <thead>
            <tr>
              <th>Order</th>
              <th>Product</th>
              <th>Qty</th>
              <th>Status</th>
              <th class="text-right">Due Date</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentOrders->take(7) as $order)
              <tr>
                <td><span class="font-semibold text-teal">{{ $order->order_number }}</span></td>
                <td>
                  <div class="font-medium text-white">{{ optional(optional($order->productSize)->product)->name ?? '—' }}</div>
                  <div class="text-[11px] text-slate-500">{{ $order->productSize->size_label ?? '' }}</div>
                </td>
                <td><span class="font-medium text-white">{{ number_format($order->quantity_required) }}</span></td>
                <td>
                  @if($order->status === 'pending')
                    <span class="badge badge-gold">Pending</span>
                  @elseif($order->status === 'in_progress')
                    <span class="badge badge-teal">In Progress</span>
                  @else
                    <span class="badge badge-green">{{ ucfirst($order->status) }}</span>
                  @endif
                </td>
                <td class="text-right"><span class="{{ $order->isOverdue() ? 'text-rose-400 font-semibold' : 'text-slate-400' }}">{{ optional($order->due_date)->format('M d, Y') ?? '—' }}</span></td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center py-16 text-slate-600">No orders found</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
(function() {
  const tealColor = '#2dd4bf';
  const violetColor = '#a78bfa';
  const bgColor = 'transparent';

  const trendData = @json($productionTrends);
  if (trendData.length && document.querySelector('#chart-trend')) {
    new ApexCharts(document.querySelector('#chart-trend'), {
      series: [{ name: 'Orders', data: trendData.map(d => d.count) }],
      chart: { type: 'area', height: 280, toolbar: { show: false }, zoom: { enabled: false }, background: bgColor, foreColor: '#64748b', animations: { enabled: true, easing: 'easeinout', speed: 1200 } },
      colors: [tealColor],
      dataLabels: { enabled: false },
      stroke: { curve: 'smooth', width: 2.5 },
      fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.32, opacityTo: 0, colorStops: [ { offset: 0, color: tealColor, opacity: 0.35 }, { offset: 100, color: tealColor, opacity: 0 } ] } },
      grid: { borderColor: 'rgba(255,255,255,0.04)', strokeDashArray: 4, padding: { left: 0, right: 0 } },
      xaxis: { categories: trendData.map(d => d.date), axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { fontSize: '11px' } } },
      yaxis: { show: false },
      tooltip: { theme: 'dark' }
    }).render();
  }

  if (document.querySelector('#chart-fleet')) {
    new ApexCharts(document.querySelector('#chart-fleet'), {
      series: [44, 55, 13],
      chart: { type: 'donut', height: 180, background: bgColor, foreColor: '#64748b' },
      labels: ['Active', 'Idle', 'Maintenance'],
      colors: [tealColor, '#334155', violetColor],
      plotOptions: { pie: { donut: { size: '75%', labels: { show: true, total: { show: true, label: 'Fleet', color: '#94a3b8', fontSize: '12px', formatter: () => '85%' }, value: { color: '#fff', fontSize: '20px', fontWeight: 700 } } } } },
      legend: { show: false },
      dataLabels: { enabled: false },
      stroke: { show: false },
      tooltip: { theme: 'dark' }
    }).render();
  }

  const notificationButton = document.getElementById('notification-toggle');
  const notificationDropdown = document.getElementById('notification-dropdown');
  if (notificationButton && notificationDropdown) {
    notificationButton.addEventListener('click', function(event) {
      event.stopPropagation();
      notificationDropdown.classList.toggle('hidden');
    });
    document.addEventListener('click', function() {
      notificationDropdown.classList.add('hidden');
    });
    notificationDropdown.addEventListener('click', function(event) {
      event.stopPropagation();
    });
  }
})();
</script>
@endpush
