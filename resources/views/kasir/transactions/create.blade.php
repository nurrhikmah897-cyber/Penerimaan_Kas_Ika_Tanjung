@extends('layouts.app')

@section('judul', 'Tambah Transaksi')

@section('isi')
    <form method="POST" action="{{ route('kasir.transactions.store') }}">
        @csrf
        <div class="row g-3 align-items-start">
            <div class="col-md-8">
                <div class="card" style="border-color:#E3E0D8;border-radius:8px">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label small" for="nama_pelanggan">Nama Pelanggan</label>
                            <input class="form-control" id="nama_pelanggan" name="nama_pelanggan"
                                   value="{{ old('nama_pelanggan') }}" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small" for="no_whatsapp_pelanggan">No. WhatsApp Pelanggan (opsional)</label>
                                <input class="form-control" id="no_whatsapp_pelanggan" name="no_whatsapp_pelanggan"
                                       value="{{ old('no_whatsapp_pelanggan') }}" placeholder="0812-xxxxxxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small" for="tanggal_transaksi">Tanggal Transaksi</label>
                                <input class="form-control" id="tanggal_transaksi" type="date" name="tanggal_transaksi"
                                       value="{{ old('tanggal_transaksi', now()->format('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small" for="keterangan">Keterangan Barang</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="2">{{ old('keterangan') }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small" for="total_transaksi">Total Transaksi (Rp)</label>
                            <input class="form-control" id="total_transaksi" type="number" min="0" name="total_transaksi"
                                   value="{{ old('total_transaksi') }}" required>
                        </div>

                        <div class="fw-semibold mb-2">Pembayaran Awal</div>
                        <label class="form-label small">Metode Pembayaran</label>
                        <div class="d-flex gap-3 mb-3">
                            @foreach (['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS', '' => 'Belum Bayar'] as $nilai => $label)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="metode" id="metode-{{ $nilai ?: 'belum' }}"
                                           value="{{ $nilai }}" @checked(old('metode', 'tunai') === $nilai)>
                                    <label class="form-check-label small" for="metode-{{ $nilai ?: 'belum' }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="mb-4">
                            <label class="form-label small" for="jumlah_dibayar">Jumlah Dibayar (Rp)</label>
                            <input class="form-control" id="jumlah_dibayar" type="number" min="0" name="jumlah_dibayar"
                                   value="{{ old('jumlah_dibayar') }}">
                        </div>

                        <button class="btn text-white fw-semibold" style="background:#116B45" type="submit">Simpan Transaksi</button>
                        <a class="btn btn-outline-secondary" href="{{ route('kasir.dashboard') }}">Batal</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card" style="border-color:#E3E0D8;border-radius:8px">
                    <div class="card-body">
                        <h2 class="fs-6 fw-semibold mb-3">Ringkasan Pembayaran</h2>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Total Transaksi</span><span id="ringkas-total">Rp0</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Dibayar</span><span id="ringkas-dibayar">Rp0</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 mb-3" style="border-top:1px solid #ECE9E1">
                            <span class="small">Sisa</span><span class="fs-5 fw-bold" id="ringkas-sisa">Rp0</span>
                        </div>
                        <div class="small text-muted mb-1">Kondisi Pembayaran</div>
                        <span class="badge belum_bayar" id="ringkas-kondisi">Belum Bayar</span>
                        <p class="small text-muted mt-2 mb-0">Kondisi ditentukan otomatis oleh sistem (Forward Chaining)</p>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        const totalInput = document.getElementById('total_transaksi');
        const dibayarInput = document.getElementById('jumlah_dibayar');
        const rupiah = n => 'Rp' + n.toLocaleString('id-ID');
        function perbaruiRingkasan() {
            const total = parseFloat(totalInput.value) || 0;
            const metode = document.querySelector('input[name="metode"]:checked')?.value;
            const dibayar = metode ? (parseFloat(dibayarInput.value) || 0) : 0;
            document.getElementById('ringkas-total').textContent = rupiah(total);
            document.getElementById('ringkas-dibayar').textContent = rupiah(dibayar);
            document.getElementById('ringkas-sisa').textContent = rupiah(Math.max(total - dibayar, 0));
            const kondisi = document.getElementById('ringkas-kondisi');
            if (total > 0 && dibayar >= total) { kondisi.textContent = 'Lunas'; kondisi.className = 'badge lunas'; }
            else if (dibayar > 0) { kondisi.textContent = 'Pembayaran Sebagian'; kondisi.className = 'badge pembayaran_sebagian'; }
            else { kondisi.textContent = 'Belum Bayar'; kondisi.className = 'badge belum_bayar'; }
        }
        [totalInput, dibayarInput].forEach(el => el.addEventListener('input', perbaruiRingkasan));
        document.querySelectorAll('input[name="metode"]').forEach(el => el.addEventListener('change', perbaruiRingkasan));
        perbaruiRingkasan();
    </script>
@endsection
