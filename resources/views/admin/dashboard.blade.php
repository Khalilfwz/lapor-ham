@extends('layouts.admin')

@section('title', 'Dashboard Verifikator — LaporHAM Admin')
@section('page-title', 'Manajemen & Verifikasi Pengaduan')

@section('content')
    <div class="flex flex-col gap-6">
        <!-- 4 KPI Cards -->
        <section aria-label="Statistik Pengaduan" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <div data-reveal data-delay="100" class="bg-white rounded-xl border border-[#e2e8f0] p-5 shadow-sm flex flex-col gap-3 transition-all duration-200 ease-out hover:border-slate-300 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-600">Total Pengaduan</span>
                    <div class="w-9 h-9 rounded-lg bg-slate-100 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">folder_open</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="font-display font-bold text-3xl text-[#131b2e] tabular-nums">{{ $stats['total'] }}</span>
                    <span class="text-xs font-medium text-slate-600">Semua Laporan</span>
                </div>
            </div>

            <div data-reveal data-delay="200" class="bg-white rounded-xl border border-[#e2e8f0] p-5 shadow-sm flex flex-col gap-3 transition-all duration-200 ease-out hover:border-slate-300 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-600">Menunggu Verifikasi</span>
                    <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">schedule</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="font-display font-bold text-3xl text-[#131b2e] tabular-nums">{{ $stats['pending'] }}</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse" aria-hidden="true"></span>
                        <span>Menunggu</span>
                    </span>
                </div>
            </div>

            <div data-reveal data-delay="300" class="bg-white rounded-xl border border-[#e2e8f0] p-5 shadow-sm flex flex-col gap-3 transition-all duration-200 ease-out hover:border-slate-300 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-600">Sedang Diproses</span>
                    <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">sync</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="font-display font-bold text-3xl text-[#131b2e] tabular-nums">{{ $stats['diproses'] }}</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-800 border border-blue-200 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse" aria-hidden="true"></span>
                        <span>Diproses</span>
                    </span>
                </div>
            </div>

            <div data-reveal data-delay="300" class="bg-white rounded-xl border border-[#e2e8f0] p-5 shadow-sm flex flex-col gap-3 transition-all duration-200 ease-out hover:border-slate-300 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-600">Selesai Ditangani</span>
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified</span>
                    </div>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="font-display font-bold text-3xl text-[#131b2e] tabular-nums">{{ $stats['selesai'] }}</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-semibold">Selesai</span>
                </div>
            </div>
        </section>

        <!-- Main Workspace: Table (8 cols) + Sticky Verification Drawer (4 cols) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Data Table Card -->
            <section data-reveal aria-label="Daftar Pengaduan Masuk" class="lg:col-span-8 bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
                <!-- Filter Toolbar -->
                <form action="{{ route('admin.dashboard') }}" method="GET" class="p-4 sm:p-5 border-b border-[#e2e8f0] flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="relative flex-1 min-w-0">
                        <label for="searchInput" class="sr-only">Cari kode tiket atau judul laporan</label>
                        <span class="material-symbols-outlined text-slate-400 text-[18px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                        <input
                            id="searchInput"
                            name="q"
                            value="{{ request('q') }}"
                            type="text"
                            placeholder="Cari kode tiket atau judul laporan..."
                            class="w-full min-h-[44px] h-11 pl-10 pr-3.5 bg-[#f8fafc] border border-[#e2e8f0] rounded-xl text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 focus:border-[#131b2e] transition-all duration-200"
                        />
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div>
                            <label for="statusFilter" class="sr-only">Filter Status</label>
                            <select id="statusFilter" name="status" class="min-h-[44px] h-11 px-3.5 bg-[#f8fafc] border border-[#e2e8f0] rounded-xl text-sm font-medium text-[#131b2e] focus:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 focus:border-[#131b2e] cursor-pointer transition-all duration-200">
                                <option value="all" @selected(request('status') === 'all' || !request('status'))>Semua Status</option>
                                <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                                <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                                <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                            </select>
                        </div>
                        <div>
                            <label for="categoryFilter" class="sr-only">Filter Kategori</label>
                            <select id="categoryFilter" name="category" class="min-h-[44px] h-11 px-3.5 bg-[#f8fafc] border border-[#e2e8f0] rounded-xl text-sm font-medium text-[#131b2e] focus:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 focus:border-[#131b2e] max-w-[210px] cursor-pointer transition-all duration-200">
                                <option value="all" @selected(request('category') === 'all' || !request('category'))>Semua Kategori</option>
                                <option value="Kebebasan Berpendapat & Berkumpul" @selected(request('category') === 'Kebebasan Berpendapat & Berkumpul')>Kebebasan Berpendapat &amp; Berkumpul</option>
                                <option value="Hak atas Rasa Aman & Tempat Tinggal" @selected(request('category') === 'Hak atas Rasa Aman & Tempat Tinggal')>Hak atas Rasa Aman &amp; Tempat Tinggal</option>
                                <option value="Diskriminasi & Intoleransi" @selected(request('category') === 'Diskriminasi & Intoleransi')>Diskriminasi &amp; Intoleransi</option>
                                <option value="Penyalahgunaan Wewenang" @selected(request('category') === 'Penyalahgunaan Wewenang')>Penyalahgunaan Wewenang</option>
                                <option value="Hak Sipil & Politik" @selected(request('category') === 'Hak Sipil & Politik')>Hak Sipil &amp; Politik</option>
                            </select>
                        </div>
                        <button type="submit"
                                class="min-h-[44px] h-11 inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#131b2e] hover:bg-[#1e293b] text-white text-xs sm:text-sm font-semibold shadow-2xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                            Terapkan
                        </button>
                    </div>
                </form>

                <!-- Reports Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f8fafc] border-b border-[#e2e8f0] text-slate-600">
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider">Kode Tiket</th>
                                <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wider">Tanggal</th>
                                <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wider">Pelapor</th>
                                <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wider">Judul &amp; Kategori</th>
                                <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wider">Status</th>
                                <th class="py-3.5 px-5 text-xs font-semibold uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="reportTableBody" class="divide-y divide-[#e2e8f0]">
                            @forelse($reports as $report)
                                @php
                                    $badgeMap = [
                                        'pending' => ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot' => 'bg-amber-500 animate-pulse'],
                                        'diproses' => ['label' => 'Diproses', 'class' => 'bg-blue-50 text-blue-800 border-blue-200', 'dot' => 'bg-blue-600 animate-pulse'],
                                        'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200', 'dot' => 'bg-emerald-600'],
                                        'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-800 border-rose-200', 'dot' => 'bg-rose-600'],
                                    ];
                                    $badge = $badgeMap[$report->status] ?? ['label' => ucfirst($report->status), 'class' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'];
                                @endphp
                                <tr
                                    id="report-row-{{ $report->id }}"
                                    class="report-row transition-colors duration-200 hover:bg-slate-50 {{ $loop->first ? 'bg-slate-50/90 ring-1 ring-inset ring-[#131b2e]/15' : '' }}"
                                    data-id="{{ $report->id }}"
                                    data-ticket="{{ $report->ticket_code }}"
                                    data-status="{{ $report->status }}"
                                    data-category="{{ $report->category }}"
                                    data-title="{{ $report->title }}"
                                >
                                    <td class="py-4 px-5 font-mono text-sm font-bold text-[#131b2e] whitespace-nowrap">
                                        <a href="{{ route('reports.show', $report->id) }}"
                                           class="hover:text-[#bb0112] hover:underline rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                                            #{{ $report->ticket_code }}
                                        </a>
                                    </td>
                                    <td class="py-4 px-4 text-xs font-medium text-slate-600 whitespace-nowrap">
                                        {{ $report->created_at?->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-4 px-4 text-sm font-medium text-[#131b2e] whitespace-nowrap">
                                        {{ $report->user->name ?? 'Warga' }}
                                    </td>
                                    <td class="py-4 px-4 max-w-xs">
                                        <p class="text-sm font-semibold text-[#131b2e] truncate">{{ $report->title }}</p>
                                        <p class="text-xs text-slate-600 truncate mt-0.5">{{ $report->category }}</p>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}" aria-hidden="true"></span>
                                            <span>{{ $badge['label'] }}</span>
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <button
                                            type="button"
                                            onclick="selectTicket({{ $report->id }}, @js($report->ticket_code), @js($report->status), @js($report->title))"
                                            class="row-action-btn min-h-[40px] inline-flex items-center justify-center px-3.5 py-2 rounded-lg text-xs font-semibold border active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 {{ $loop->first ? 'bg-[#131b2e] text-white border-[#131b2e]' : 'text-[#131b2e] bg-white border-slate-300 hover:bg-[#131b2e] hover:text-white hover:border-[#131b2e]' }}"
                                        >
                                            Tinjau &amp; Verifikasi
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 px-6 text-center text-sm text-slate-600">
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
            <aside data-reveal data-delay="100" aria-label="Panel Verifikasi Cepat" class="lg:col-span-4 lg:sticky lg:top-6 bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6 flex flex-col gap-5">
                <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100">
                    <div class="min-w-0">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-[#bb0112]">Tindakan Verifikator</span>
                        <h2 id="previewTitle" class="font-display font-bold text-base text-[#131b2e] mt-1 leading-snug">
                            {{ $firstReport ? 'Verifikasi Cepat — #' . $firstReport->ticket_code : 'Pilih Laporan' }}
                        </h2>
                    </div>
                    <span class="w-9 h-9 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">fact_check</span>
                    </span>
                </div>

                <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0]">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-600 block">Ringkasan Kasus</span>
                    <p id="previewSummary" class="text-sm font-semibold text-[#131b2e] mt-1.5 leading-snug">
                        {{ $firstReport ? $firstReport->title : 'Klik tombol "Tinjau & Verifikasi" pada salah satu baris laporan.' }}
                    </p>
                    <div id="previewDetailWrapper" class="mt-3 pt-3 border-t border-slate-200/80 {{ $firstReport ? '' : 'hidden' }}">
                        <a id="previewDetailLink"
                        href="{{ $firstReport ? route('reports.show', $firstReport->id) : '#' }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center text-xs font-semibold text-[#bb0112] hover:text-[#9e010f] underline underline-offset-4 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] rounded">
                            Lihat Detail Kronologi &amp; Bukti Lengkap
                        </a>
                    </div>
                </div>

                <form
                    id="verificationForm"
                    action="{{ $firstReport ? '/admin/laporan/' . $firstReport->id : '#' }}"
                    method="POST"
                    class="flex flex-col gap-5"
                >
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-col gap-2">
                        <label for="statusSelect" class="text-sm font-semibold text-[#131b2e]">Status Laporan</label>
                        <select id="statusSelect" name="statusSelect" required
                                class="w-full min-h-[44px] h-11 px-3.5 bg-[#f8fafc] border border-[#e2e8f0] rounded-xl text-sm font-medium text-[#131b2e] focus:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 focus:border-[#131b2e] cursor-pointer transition-all duration-200">
                            <option value="pending" @selected(($firstReport?->status ?? '') === 'pending')>Menunggu</option>
                            <option value="diproses" @selected(($firstReport?->status ?? '') === 'diproses')>Diproses</option>
                            <option value="selesai" @selected(($firstReport?->status ?? '') === 'selesai')>Selesai</option>
                            <option value="ditolak" @selected(($firstReport?->status ?? '') === 'ditolak')>Ditolak</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="followUpNotes" class="text-sm font-semibold text-[#131b2e]">Catatan Tindak Lanjut</label>
                        <textarea
                            id="followUpNotes"
                            name="followUpNotes"
                            rows="4"
                            required
                            placeholder="Tuliskan hasil verifikasi berkas, rekomendasi investigasi, atau alasan penolakan..."
                            class="w-full px-3.5 py-3 bg-[#f8fafc] border border-[#e2e8f0] rounded-xl text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 focus:border-[#131b2e] resize-none leading-relaxed transition-all duration-200"
                        ></textarea>
                    </div>

                    <button
                        id="saveStatusBtn"
                        type="submit"
                        {{ $firstReport ? '' : 'disabled' }}
                        class="w-full min-h-[44px] inline-flex items-center justify-center px-5 py-3 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#9e010f] shadow-sm shadow-[#bb0112]/25 hover:shadow-md hover:shadow-[#bb0112]/35 active:scale-[0.98] transition-all duration-200 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2"
                    >
                        Simpan Perubahan Status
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

        // Reset all rows & row buttons to inactive state
        tableRows.forEach(row => {
            row.classList.remove('bg-slate-50/90', 'ring-1', 'ring-inset', 'ring-[#131b2e]/15');
            const btn = row.querySelector('.row-action-btn');
            if (btn) {
                btn.classList.remove('bg-[#131b2e]', 'text-white', 'border-[#131b2e]');
                btn.classList.add('text-[#131b2e]', 'bg-white', 'border-slate-300');
            }
        });

        // Highlight active row & its action button
        const selectedRow = document.getElementById('report-row-' + reportId);
        if (selectedRow) {
            selectedRow.classList.add('bg-slate-50/90', 'ring-1', 'ring-inset', 'ring-[#131b2e]/15');
            const activeBtn = selectedRow.querySelector('.row-action-btn');
            if (activeBtn) {
                activeBtn.classList.remove('text-[#131b2e]', 'bg-white', 'border-slate-300');
                activeBtn.classList.add('bg-[#131b2e]', 'text-white', 'border-[#131b2e]');
            }
        }

        const detailWrapper = document.getElementById('previewDetailWrapper');
        const detailLink = document.getElementById('previewDetailLink');
        if (detailWrapper && detailLink) {
            detailLink.href = '/laporan/' + reportId;
            detailWrapper.classList.remove('hidden');
        }

        document.getElementById('followUpNotes').focus();
    }
</script>
@endpush