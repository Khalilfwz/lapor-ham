@extends('layouts.admin')

@section('title', 'Dashboard Verifikator — LaporHAM Admin')
@section('page-title', 'Manajemen & Verifikasi Pengaduan')

@section('content')
    <div class="flex flex-col gap-6">
        <!-- 4 KPI Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <div data-reveal data-delay="100" class="bg-white rounded-xl border border-border-subtle p-5 shadow-sm flex flex-col gap-3 transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pengaduan</span>
                    <div class="w-9 h-9 rounded-lg bg-slate-100 text-navy flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">folder_open</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between">
                    <span class="font-display font-bold text-3xl text-navy tabular-nums">{{ $stats['total'] }}</span>
                    <span class="text-xs text-slate-500">Semua Laporan</span>
                </div>
            </div>

            <div data-reveal data-delay="200" class="bg-white rounded-xl border border-border-subtle p-5 shadow-sm flex flex-col gap-3 transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Verifikasi</span>
                    <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">schedule</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between">
                    <span class="font-display font-bold text-3xl text-navy tabular-nums">{{ $stats['pending'] }}</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                        Pending
                    </span>
                </div>
            </div>

            <div data-reveal data-delay="300" class="bg-white rounded-xl border border-border-subtle p-5 shadow-sm flex flex-col gap-3 transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sedang Diproses</span>
                    <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">sync</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between">
                    <span class="font-display font-bold text-3xl text-navy tabular-nums">{{ $stats['diproses'] }}</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                        Investigasi
                    </span>
                </div>
            </div>

            <div data-reveal data-delay="300" class="bg-white rounded-xl border border-border-subtle p-5 shadow-sm flex flex-col gap-3 transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Selesai Ditangani</span>
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">verified</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between">
                    <span class="font-display font-bold text-3xl text-navy tabular-nums">{{ $stats['selesai'] }}</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold">Selesai</span>
                </div>
            </div>
        </section>

        <!-- Main Workspace: Table (8 cols) + Sticky Verification Drawer (4 cols) -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <!-- Data Table Card -->
            <section data-reveal class="xl:col-span-8 bg-white rounded-xl border border-border-subtle shadow-sm overflow-hidden">
                <!-- Filter Toolbar -->
                <form action="{{ route('admin.dashboard') }}" method="GET" class="p-4 sm:p-5 border-b border-border-subtle flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="relative flex-1 min-w-0">
                        <span class="material-symbols-outlined text-slate-400 text-[18px] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                        <input
                            id="searchInput"
                            name="q"
                            value="{{ request('q') }}"
                            type="text"
                            placeholder="Cari kode tiket atau judul laporan..."
                            class="w-full pl-9 pr-3 py-2 bg-surface border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all"
                        />
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <select id="statusFilter" name="status" class="px-3 py-2 bg-surface border border-border-subtle rounded-lg text-sm text-navy focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e]">
                            <option value="all" @selected(request('status') === 'all' || !request('status'))>Semua Status</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                            <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                            <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                            <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                        </select>
                        <select id="categoryFilter" name="category" class="px-3 py-2 bg-surface border border-border-subtle rounded-lg text-sm text-navy focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] max-w-[200px]">
                            <option value="all" @selected(request('category') === 'all' || !request('category'))>Semua Kategori</option>
                            <option value="Kebebasan Berpendapat & Berkumpul" @selected(request('category') === 'Kebebasan Berpendapat & Berkumpul')>Kebebasan Berpendapat &amp; Berkumpul</option>
                            <option value="Hak atas Rasa Aman & Tempat Tinggal" @selected(request('category') === 'Hak atas Rasa Aman & Tempat Tinggal')>Hak atas Rasa Aman &amp; Tempat Tinggal</option>
                            <option value="Diskriminasi & Intoleransi" @selected(request('category') === 'Diskriminasi & Intoleransi')>Diskriminasi &amp; Intoleransi</option>
                            <option value="Penyalahgunaan Wewenang" @selected(request('category') === 'Penyalahgunaan Wewenang')>Penyalahgunaan Wewenang</option>
                            <option value="Hak Sipil & Politik" @selected(request('category') === 'Hak Sipil & Politik')>Hak Sipil &amp; Politik</option>
                        </select>
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-navy hover:bg-navy-light text-white text-xs font-semibold transition-colors">
                            Terapkan
                        </button>
                    </div>
                </form>

                <!-- Reports Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface border-b border-border-subtle text-slate-500">
                                <th class="py-3 px-5 text-xs font-semibold uppercase tracking-wider">Kode Tiket</th>
                                <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wider">Tanggal</th>
                                <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wider">Pelapor</th>
                                <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wider">Judul &amp; Kategori</th>
                                <th class="py-3 px-4 text-xs font-semibold uppercase tracking-wider">Status</th>
                                <th class="py-3 px-5 text-xs font-semibold uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="reportTableBody" class="divide-y divide-border-subtle">
                            @forelse($reports as $report)
                                @php
                                    $badgeMap = [
                                        'pending' => ['label' => 'Pending', 'class' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500 animate-pulse'],
                                        'diproses' => ['label' => 'Diproses', 'class' => 'bg-blue-50 text-blue-700 border-blue-200', 'dot' => 'bg-blue-600 animate-pulse'],
                                        'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-600'],
                                        'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-700 border-rose-200', 'dot' => 'bg-rose-600'],
                                    ];
                                    $badge = $badgeMap[$report->status] ?? ['label' => ucfirst($report->status), 'class' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'];
                                @endphp
                                <tr
                                    id="report-row-{{ $report->id }}"
                                    class="report-row transition-colors hover:bg-slate-50 {{ $loop->first ? 'bg-blue-50/70 ring-1 ring-inset ring-navy/20' : '' }}"
                                    data-id="{{ $report->id }}"
                                    data-ticket="{{ $report->ticket_code }}"
                                    data-status="{{ $report->status }}"
                                    data-category="{{ $report->category }}"
                                    data-title="{{ $report->title }}"
                                >
                                    <td class="py-4 px-5 font-mono text-sm font-bold text-navy whitespace-nowrap">
                                        <a href="{{ route('reports.show', $report->id) }}" class="hover:text-crimson hover:underline">
                                            #{{ $report->ticket_code }}
                                        </a>
                                    </td>
                                    <td class="py-4 px-4 text-xs text-slate-500 whitespace-nowrap">
                                        {{ $report->created_at?->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-4 px-4 text-sm text-navy whitespace-nowrap">
                                        {{ $report->user->name ?? 'Warga' }}
                                    </td>
                                    <td class="py-4 px-4 max-w-xs">
                                        <p class="text-sm font-semibold text-navy truncate">{{ $report->title }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $report->category }}</p>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                            <span>{{ $badge['label'] }}</span>
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <button
                                            type="button"
                                            onclick="selectTicket({{ $report->id }}, @js($report->ticket_code), @js($report->status), @js($report->title))"
                                            class="px-3 py-1.5 rounded-lg bg-navy hover:bg-navy-light text-white text-xs font-semibold transition-colors"
                                        >
                                            Tinjau &amp; Verifikasi
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 px-6 text-center text-sm text-slate-500">
                                        Tidak ada laporan pengaduan yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Sticky Quick Verification Panel -->
            @php
                $firstReport = $reports->first();
            @endphp
            <aside data-reveal data-delay="100" class="xl:col-span-4 xl:sticky xl:top-24 bg-white rounded-xl border border-border-subtle shadow-sm p-6 flex flex-col gap-5">
                <div class="flex items-start justify-between gap-2 pb-4 border-b border-border-subtle">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-crimson">Tindakan Verifikator</span>
                        <h2 id="previewTitle" class="font-display font-bold text-base text-navy mt-0.5">
                            {{ $firstReport ? 'Verifikasi Cepat — #' . $firstReport->ticket_code : 'Pilih Laporan' }}
                        </h2>
                    </div>
                    <span class="material-symbols-outlined text-slate-400 text-[22px]">fact_check</span>
                </div>

                <div class="p-3.5 rounded-lg bg-surface border border-border-subtle">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 block">Ringkasan Kasus</span>
                    <p id="previewSummary" class="text-sm font-medium text-navy mt-1">
                        {{ $firstReport ? $firstReport->title : 'Klik tombol "Tinjau & Verifikasi" pada salah satu baris laporan.' }}
                    </p>
                </div>

                <form
                    id="verificationForm"
                    action="{{ $firstReport ? '/admin/laporan/' . $firstReport->id : '#' }}"
                    method="POST"
                    class="flex flex-col gap-4"
                >
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-col gap-1.5">
                        <label for="statusSelect" class="text-sm font-semibold text-navy">Status Laporan</label>
                        <select id="statusSelect" name="statusSelect" required class="w-full px-3.5 py-2.5 bg-surface border border-border-subtle rounded-lg text-sm text-navy focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e]">
                            <option value="pending" @selected(($firstReport?->status ?? '') === 'pending')>Pending</option>
                            <option value="diproses" @selected(($firstReport?->status ?? '') === 'diproses')>Diproses</option>
                            <option value="selesai" @selected(($firstReport?->status ?? '') === 'selesai')>Selesai</option>
                            <option value="ditolak" @selected(($firstReport?->status ?? '') === 'ditolak')>Ditolak</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="followUpNotes" class="text-sm font-semibold text-navy">Catatan Tindak Lanjut</label>
                        <textarea
                            id="followUpNotes"
                            name="followUpNotes"
                            rows="4"
                            required
                            placeholder="Tuliskan hasil verifikasi berkas, rekomendasi investigasi, atau alasan penolakan..."
                            class="w-full px-3.5 py-2.5 bg-surface border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] resize-none"
                        ></textarea>
                    </div>

                    <button
                        id="saveStatusBtn"
                        type="submit"
                        {{ $firstReport ? '' : 'disabled' }}
                        class="w-full py-2.5 px-4 rounded-lg bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-sm hover:shadow active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2 disabled:opacity-50"
                    >
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Simpan Perubahan Status</span>
                    </button>
                </form>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const categoryFilter = document.getElementById('categoryFilter');
    const tableRows = document.querySelectorAll('#reportTableBody tr.report-row');

    function filterTable() {
        const query = searchInput.value.toLowerCase();
        const status = statusFilter.value;
        const category = categoryFilter.value;

        tableRows.forEach(row => {
            const ticket = row.dataset.ticket.toLowerCase();
            const title = row.dataset.title.toLowerCase();
            const rowStatus = row.dataset.status;
            const rowCategory = row.dataset.category;

            const matchesSearch = ticket.includes(query) || title.includes(query);
            const matchesStatus = !status || status === 'all' || rowStatus === status;
            const matchesCategory = !category || category === 'all' || rowCategory === category;

            row.style.display = (matchesSearch && matchesStatus && matchesCategory) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
    categoryFilter.addEventListener('change', filterTable);

    function selectTicket(reportId, ticketCode, currentStatus, title) {
        const form = document.getElementById('verificationForm');
        form.action = '/admin/laporan/' + reportId;

        document.getElementById('previewTitle').textContent = 'Verifikasi Cepat — #' + ticketCode;
        document.getElementById('previewSummary').textContent = title;
        document.getElementById('statusSelect').value = currentStatus;
        document.getElementById('saveStatusBtn').disabled = false;

        // Highlight active row
        tableRows.forEach(row => {
            row.classList.remove('bg-blue-50/70', 'ring-1', 'ring-inset', 'ring-navy/20');
        });
        const selectedRow = document.getElementById('report-row-' + reportId);
        if (selectedRow) {
            selectedRow.classList.add('bg-blue-50/70', 'ring-1', 'ring-inset', 'ring-navy/20');
        }

        document.getElementById('followUpNotes').focus();
    }
</script>
@endpush