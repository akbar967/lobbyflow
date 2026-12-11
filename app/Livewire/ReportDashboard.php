<?php

namespace App\Livewire;

use App\Models\Employee;
use App\Models\Visitor;
use App\Services\GeminiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('components.layouts.app')]
#[Title('Laporan Bulanan Tamu - LobbyFlow')]
class ReportDashboard extends Component
{
    use WithPagination;

    public string $selectedMonth = '';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public string $selectedDepartment = 'ALL';

    public array $stats = [
        'total' => 0,
        'inside' => 0,
        'checked_out' => 0,
        'top_instansi' => '-',
        'top_host' => '-',
    ];

    public array $aiSummary = [];

    public array $dailyDates = [];

    public array $dailyCounts = [];

    public array $instansiLabels = [];

    public array $instansiCounts = [];

    public static function normalizeMonth(?string $month): string
    {
        if ($month && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            return $month;
        }

        return now()->format('Y-m');
    }

    public static function normalizeDate(?string $date): ?string
    {
        if ($date && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            try {
                return Carbon::createFromFormat('Y-m-d', $date)->format('Y-m-d');
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: string, 3: bool}
     */
    public static function resolveDateRange(?string $month, ?string $startDate, ?string $endDate): array
    {
        $normalizedStart = self::normalizeDate($startDate);
        $normalizedEnd = self::normalizeDate($endDate);

        if ($normalizedStart || $normalizedEnd) {
            $from = Carbon::parse($normalizedStart ?? $normalizedEnd)->startOfDay();
            $to = Carbon::parse($normalizedEnd ?? $normalizedStart)->endOfDay();

            if ($from->gt($to)) {
                [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
            }

            $label = $from->format('d M Y').' - '.$to->format('d M Y');

            return [$from, $to, $label, true];
        }

        $normalizedMonth = self::normalizeMonth($month);
        $startOfMonth = Carbon::parse($normalizedMonth.'-01')->startOfMonth();
        $endOfMonth = Carbon::parse($normalizedMonth.'-01')->endOfMonth();

        return [$startOfMonth, $endOfMonth, $normalizedMonth, false];
    }

    public function mount(): void
    {
        $this->selectedMonth = self::normalizeMonth((string) request()->query('month', now()->format('Y-m')));
        $this->startDate = self::normalizeDate(request()->query('start_date'));
        $this->endDate = self::normalizeDate(request()->query('end_date'));
        $this->loadReportData();
    }

    public function loadReportData(): void
    {
        $this->selectedMonth = self::normalizeMonth($this->selectedMonth);
        [$rangeStart, $rangeEnd, $periodLabel, $isCustomRange] = self::resolveDateRange(
            $this->selectedMonth,
            $this->startDate,
            $this->endDate
        );

        $visitors = Visitor::with('employee')
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->when($this->selectedDepartment !== 'ALL', function ($query) {
                $query->whereHas('employee', fn ($q) => $q->where('department', $this->selectedDepartment));
            })
            ->latest()
            ->get();

        $totalVisitors = $visitors->count();
        $totalInside = $visitors->where('status', 'INSIDE')->count();
        $totalCheckedOut = $visitors->where('status', 'CHECKED_OUT')->count();

        $topInstansi = $visitors->groupBy('instansi')
            ->sortByDesc(fn ($items) => $items->count())
            ->keys()
            ->first() ?? '-';

        $topHost = $visitors->groupBy(fn ($v) => $v->employee?->name ?? $v->host_tujuan ?? '-')
            ->sortByDesc(fn ($items) => $items->count())
            ->keys()
            ->first() ?? '-';

        $this->stats = [
            'total' => $totalVisitors,
            'inside' => $totalInside,
            'checked_out' => $totalCheckedOut,
            'top_instansi' => $topInstansi,
            'top_host' => $topHost,
        ];

        // AI Executive Summary
        $geminiService = app(GeminiService::class);
        $this->aiSummary = $geminiService->generateExecutiveSummary($this->stats, $periodLabel);

        // Daily Trend Chart Data (O(N) single pass grouping)
        $groupedByDate = $visitors->groupBy(fn ($v) => Carbon::parse($v->created_at)->format('Y-m-d'))
            ->map(fn ($items) => $items->count());

        $dailyDates = [];
        $dailyCounts = [];
        $cursor = $rangeStart->copy()->startOfDay();
        $endDay = $rangeEnd->copy()->startOfDay();
        $totalDays = $cursor->diffInDays($endDay) + 1;

        while ($cursor->lte($endDay)) {
            $dateString = $cursor->format('Y-m-d');
            $dailyDates[] = $isCustomRange || $totalDays > 31 ? $cursor->format('d/m') : (string) $cursor->day;
            $dailyCounts[] = (int) ($groupedByDate[$dateString] ?? 0);
            $cursor->addDay();
        }

        $this->dailyDates = $dailyDates;
        $this->dailyCounts = $dailyCounts;

        // Top 5 Instansi Chart Data
        $top5Instansi = $visitors->groupBy('instansi')
            ->map(fn ($items) => $items->count())
            ->sortDesc()
            ->take(5);

        $this->instansiLabels = $top5Instansi->keys()->toArray();
        $this->instansiCounts = $top5Instansi->values()->toArray();

        // Dispatch browser event agar Chart.js langsung mengupdate grafik reaktif tanpa reload
        $this->dispatch('charts-updated', [
            'dates' => $this->dailyDates,
            'counts' => $this->dailyCounts,
            'inside' => $this->stats['inside'],
            'checked_out' => $this->stats['checked_out'],
            'instansiLabels' => $this->instansiLabels,
            'instansiCounts' => $this->instansiCounts,
        ]);
    }

    public function updatedSelectedMonth(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
        $this->loadReportData();
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
        $this->loadReportData();
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
        $this->loadReportData();
    }

    public function resetDateRange(): void
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->resetPage();
        $this->loadReportData();
    }

    public function updatedSelectedDepartment(): void
    {
        $this->resetPage();
        $this->loadReportData();
    }

    public function exportExcel(): StreamedResponse
    {
        return self::streamCsv($this->selectedMonth, $this->selectedDepartment, $this->startDate, $this->endDate);
    }

    /**
     * HTTP Streamed Response for Excel / CSV Export (menggantikan ReportController::exportExcel)
     */
    public static function handleExportExcel(Request $request): StreamedResponse
    {
        $selectedMonth = self::normalizeMonth($request->input('month'));
        $selectedDepartment = (string) $request->input('department', 'ALL');
        $startDate = self::normalizeDate($request->input('start_date'));
        $endDate = self::normalizeDate($request->input('end_date'));

        return self::streamCsv($selectedMonth, $selectedDepartment, $startDate, $endDate);
    }

    public static function streamCsv(
        string $selectedMonth,
        string $selectedDepartment = 'ALL',
        ?string $startDate = null,
        ?string $endDate = null
    ): StreamedResponse {
        [$rangeStart, $rangeEnd, $periodLabel, $isCustomRange] = self::resolveDateRange(
            $selectedMonth,
            $startDate,
            $endDate
        );

        $visitors = Visitor::with('employee')
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->when($selectedDepartment !== 'ALL' && $selectedDepartment !== '', function ($query) use ($selectedDepartment) {
                $query->whereHas('employee', fn ($q) => $q->where('department', $selectedDepartment));
            })
            ->oldest()
            ->get();

        $fileSuffix = $isCustomRange
            ? $rangeStart->format('Y-m-d').'_sd_'.$rangeEnd->format('Y-m-d')
            : self::normalizeMonth($selectedMonth);
        $fileName = 'Laporan-Tamu-LobbyFlow-'.$fileSuffix.'.csv';

        return response()->streamDownload(function () use ($visitors) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'No',
                'Kode Pass ID',
                'Nama Tamu',
                'Instansi / Perusahaan',
                'Host (Pegawai Dituju)',
                'Departemen Host',
                'Keperluan Kunjungan',
                'Waktu Check-In',
                'Waktu Check-Out',
                'Durasi Kunjungan',
                'Status',
            ]);

            foreach ($visitors as $index => $v) {
                fputcsv($handle, [
                    $index + 1,
                    $v->qr_code ?: ('PASS-'.$v->id),
                    $v->name ?: $v->nama_tamu,
                    $v->instansi,
                    $v->employee?->name ?: $v->host_tujuan ?: '-',
                    $v->employee?->department ?: '-',
                    $v->purpose ?: $v->keperluan ?: '-',
                    $v->waktu_checkin ?: $v->check_in_at ?: $v->created_at,
                    $v->waktu_checkout ?: $v->check_out_at ?: '-',
                    $v->durasi ?: '-',
                    match ($v->status) {
                        'INSIDE' => 'Di Dalam Gedung',
                        'SCHEDULED' => 'Terjadwal (Pra-Registrasi)',
                        default => 'Selesai / Check-Out',
                    },
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    /**
     * HTTP Handler for PDF Print Layout (menggantikan ReportController::exportPdf)
     */
    public static function handleExportPdf(Request $request, GeminiService $geminiService)
    {
        $selectedMonth = self::normalizeMonth($request->input('month'));
        $selectedDepartment = (string) $request->input('department', 'ALL');
        $startDate = self::normalizeDate($request->input('start_date'));
        $endDate = self::normalizeDate($request->input('end_date'));
        [$rangeStart, $rangeEnd, $periodLabel] = self::resolveDateRange($selectedMonth, $startDate, $endDate);

        $visitors = Visitor::with('employee')
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->when($selectedDepartment !== 'ALL' && $selectedDepartment !== '', function ($query) use ($selectedDepartment) {
                $query->whereHas('employee', fn ($q) => $q->where('department', $selectedDepartment));
            })
            ->oldest()
            ->get();

        $stats = [
            'total' => $visitors->count(),
            'inside' => $visitors->where('status', 'INSIDE')->count(),
            'checked_out' => $visitors->where('status', 'CHECKED_OUT')->count(),
            'top_instansi' => $visitors->groupBy('instansi')->sortByDesc(fn ($i) => $i->count())->keys()->first() ?? '-',
            'top_host' => $visitors->groupBy(fn ($v) => $v->employee?->name ?? $v->host_tujuan ?? '-')->sortByDesc(fn ($i) => $i->count())->keys()->first() ?? '-',
        ];

        $aiSummary = $geminiService->generateExecutiveSummary($stats, $periodLabel);

        return view('reports.print_pdf', compact('visitors', 'selectedMonth', 'periodLabel', 'stats', 'aiSummary'));
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return $this->redirect(route('login'));
    }

    public function render()
    {
        $this->selectedMonth = self::normalizeMonth($this->selectedMonth);
        [$rangeStart, $rangeEnd, $periodLabel, $isCustomRange] = self::resolveDateRange(
            $this->selectedMonth,
            $this->startDate,
            $this->endDate
        );

        $visitors = Visitor::with('employee')
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->when($this->selectedDepartment !== 'ALL', function ($query) {
                $query->whereHas('employee', fn ($q) => $q->where('department', $this->selectedDepartment));
            })
            ->latest()
            ->paginate(10);

        $departments = Employee::query()
            ->whereNotNull('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('livewire.report-dashboard', [
            'visitors' => $visitors,
            'departments' => $departments,
            'periodLabel' => $isCustomRange ? $periodLabel : Carbon::parse($this->selectedMonth.'-01')->format('F Y'),
            'isCustomRange' => $isCustomRange,
        ]);
    }
}
