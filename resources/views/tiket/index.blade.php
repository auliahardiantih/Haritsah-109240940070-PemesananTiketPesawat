<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AwanBiru — Pemesanan Tiket Pesawat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FFF9F2] text-slate-800 antialiased">

    {{-- Navbar --}}
    <nav class="bg-white/90 backdrop-blur border-b border-orange-100 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 py-3.5 flex items-center justify-between">
            <a href="{{ route('tiket.index') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 to-rose-500 text-white font-extrabold flex items-center justify-center shadow-sm">
                    AB
                </span>
                <div>
                    <span class="font-extrabold text-lg tracking-tight text-slate-900">AwanBiru</span>
                    <span class="block text-[11px] text-orange-600 font-semibold -mt-1">Tiket Pesawat Domestik</span>
                </div>
            </a>
            <div class="text-xs sm:text-sm font-medium text-slate-600">
                Terbang nyaman ke berbagai kota
            </div>
        </div>
    </nav>

    {{-- Hero Banner Bergambar + Form Pencarian --}}
    <section class="relative max-w-6xl mx-auto px-4 pt-6">
        <div class="relative rounded-3xl overflow-hidden shadow-lg min-h-[300px] flex items-end">
            <img
                src="{{ asset('images/destinasi/bali.jpg') }}"
                alt="Pemandangan destinasi liburan"
                class="absolute inset-0 w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/45 to-sky-900/20"></div>

            <div class="relative z-10 p-6 sm:p-10 w-full text-white">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-400 text-slate-950 mb-3">
                    Promo Akhir Tahun Tersedia
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold leading-tight max-w-2xl">
                    Cari jadwal terbang dan booking kursi tanpa ribet.
                </h1>
                <p class="text-sm sm:text-base text-orange-100 mt-2 max-w-xl">
                    Pilih kota asal, tujuan liburan, dan tanggal keberangkatan langsung dari daftar maskapai aktif.
                </p>
            </div>
        </div>

        {{-- Search Bar --}}
        <form action="{{ route('tiket.index') }}" method="GET"
              class="-mt-8 relative z-20 mx-2 sm:mx-6 bg-white rounded-2xl shadow-xl border border-orange-100 p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Kota Asal</label>
                <input type="text" name="asal" value="{{ request('asal') }}" placeholder="Contoh: Jakarta"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-orange-500">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Kota Tujuan</label>
                <input type="text" name="tujuan" value="{{ request('tujuan') }}" placeholder="Contoh: Bali, Lombok"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-orange-500">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Tanggal Berangkat</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-orange-500">
            </div>
            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-2.5 px-4 rounded-xl text-sm transition cursor-pointer">
                    Cari Tiket
                </button>
                <a href="{{ route('tiket.index') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 px-3.5 rounded-xl text-sm transition">
                    Reset
                </a>
            </div>
        </form>
    </section>

    {{-- Notifikasi Sukses / Error --}}
    <div class="max-w-6xl mx-auto px-4 mt-6">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3.5 rounded-2xl text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3.5 rounded-2xl text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3.5 rounded-2xl text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Daftar Penerbangan Berwarna & Bergambar --}}
    <main class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-extrabold text-slate-900">Jadwal Penerbangan Tersedia</h2>
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-orange-100 text-orange-700">
                    {{ $penerbangans->count() }} Rute
                </span>
            </div>

            @php
                $badgeColors = [
                    'sky' => 'bg-sky-100 text-sky-800 border-sky-200',
                    'amber' => 'bg-amber-100 text-amber-800 border-amber-200',
                    'emerald' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    'rose' => 'bg-rose-100 text-rose-800 border-rose-200',
                ];
            @endphp

            @forelse($penerbangans as $p)
                @php $warna = $badgeColors[$p->aksen_warna] ?? $badgeColors['sky']; @endphp
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col sm:flex-row">
                    <div class="sm:w-48 h-44 sm:h-auto relative shrink-0">
                        <img src="{{ asset($p->gambar_destinasi) }}" alt="{{ $p->kota_tujuan }}"
                             class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 text-xs font-bold px-2.5 py-1 rounded-lg bg-white/95 text-slate-900 shadow">
                            {{ $p->kota_tujuan }}
                        </span>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold px-2.5 py-1 rounded-md border {{ $warna }}">
                                    {{ $p->maskapai }} • {{ $p->kode_penerbangan }}
                                </span>
                                <span class="text-xs font-semibold text-slate-500">
                                    Sisa {{ $p->sisa_kursi }} kursi
                                </span>
                            </div>

                            <div class="mt-3 flex items-center justify-between gap-4">
                                <div>
                                    <div class="text-lg font-extrabold text-slate-900">
                                        {{ $p->waktu_berangkat->format('H:i') }}
                                    </div>
                                    <div class="text-xs font-medium text-slate-600">{{ $p->asal }}</div>
                                </div>

                                <div class="flex-1 text-center">
                                    <div class="text-[11px] font-semibold text-orange-600">Langsung</div>
                                    <div class="h-[2px] bg-gradient-to-r from-orange-300 via-orange-500 to-sky-400 my-1"></div>
                                    <div class="text-[11px] text-slate-400">{{ $p->waktu_berangkat->format('d M Y') }}</div>
                                </div>

                                <div class="text-right">
                                    <div class="text-lg font-extrabold text-slate-900">
                                        {{ $p->waktu_tiba->format('H:i') }}
                                    </div>
                                    <div class="text-xs font-medium text-slate-600">{{ $p->tujuan }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Harga per penumpang</span>
                                <span class="text-base font-extrabold text-orange-600">
                                    Rp {{ number_format($p->harga, 0, ',', '.') }}
                                </span>
                            </div>
                            <button type="button"
                                    onclick="pilihPenerbangan({{ $p->id }}, '{{ $p->maskapai }} ({{ $p->kode_penerbangan }}) - {{ $p->kota_tujuan }}')"
                                    class="bg-slate-900 hover:bg-orange-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition cursor-pointer">
                                Pilih Rute Ini
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl p-8 text-center border border-slate-200">
                    <p class="font-bold text-slate-700">Jadwal penerbangan tidak ditemukan.</p>
                    <p class="text-sm text-slate-500 mt-1">Coba ubah filter pencarian atau klik Reset.</p>
                </div>
            @endforelse
        </div>

        {{-- Kolom Kanan: Form Booking & Pemesanan Terbaru --}}
        <aside class="space-y-6">
            <div class="bg-white rounded-2xl border border-orange-200 shadow-md p-5">
                <h2 class="text-lg font-extrabold text-slate-900 mb-1">Form Pemesanan Tiket</h2>
                <p class="text-xs text-slate-500 mb-4">Isi data penumpang lalu konfirmasi pemesanan.</p>

                <form action="{{ route('tiket.pesan') }}" method="POST" class="space-y-3.5">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Penerbangan</label>
                        <select id="penerbangan_id" name="penerbangan_id" required
                                class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-orange-50/40 focus:outline-none focus:border-orange-500">
                            @foreach($penerbangans as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->maskapai }} ({{ $p->kode_penerbangan }}) — {{ $p->kota_tujuan }} — Rp {{ number_format($p->harga, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        <p id="label-terpilih" class="text-[11px] text-orange-600 font-semibold mt-1"></p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Penumpang</label>
                        <input type="text" name="nama_penumpang" value="{{ old('nama_penumpang') }}" required
                               placeholder="Sesuai KTP / identitas"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:border-orange-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif</label>
                        <input type="email" name="email_penumpang" value="{{ old('email_penumpang') }}" required
                               placeholder="nama@email.com"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:border-orange-500">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">No. HP / WA</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" required
                                   placeholder="0812xxxxxxxx"
                                   class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Kursi</label>
                            <input type="number" name="jumlah_kursi" min="1" max="9" value="{{ old('jumlah_kursi', 1) }}" required
                                   class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:border-orange-500">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-orange-500 to-rose-500 hover:from-orange-600 hover:to-rose-600 text-white font-bold py-3 rounded-xl text-sm shadow transition cursor-pointer">
                        Konfirmasi & Terbitkan Kode Booking
                    </button>
                </form>
            </div>

            {{-- Riwayat Booking Terbaru --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <h3 class="text-sm font-extrabold text-slate-900 mb-3">Booking Terbaru</h3>
                <div class="space-y-3">
                    @forelse($riwayat as $item)
                        <div class="p-3 rounded-xl bg-sky-50/70 border border-sky-100 text-xs">
                            <div class="flex items-center justify-between font-bold text-slate-900">
                                <span>{{ $item->kode_booking }}</span>
                                <span class="text-sky-700">{{ $item->status }}</span>
                            </div>
                            <div class="text-slate-700 mt-0.5 font-medium">{{ $item->nama_penumpang }} ({{ $item->jumlah_kursi }} kursi)</div>
                            <div class="text-slate-500 mt-0.5">
                                {{ $item->penerbangan->kota_tujuan ?? '-' }} • Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada transaksi tiket masuk.</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </main>

    <script>
        function pilihPenerbangan(id, ringkasan) {
            const select = document.getElementById('penerbangan_id');
            const label = document.getElementById('label-terpilih');
            select.value = id;
            label.textContent = 'Terpilih: ' + ringkasan;
            select.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    </script>
</body>
</html>