@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Form Pembayaran</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-lg shadow-md border border-gray-100">
            <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Pilih Pesanan</label>
                    <select name="pesanan_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach($pesanans as $pesanan)
                            <option value="{{ $pesanan->id }}">Pesanan #{{ $pesanan->id }} - Rp{{ number_format($pesanan->total) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Jumlah Bayar</label>
                    <input type="number" name="jumlah_bayar" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: 500000">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
                    <select name="metode_bayar" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="transfer">Transfer Bank</option>
                        <option value="tunai">Tunai</option>
                        <option value="e-wallet">E-Wallet</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Bukti Transfer (Opsional)</label>
                    <input type="file" name="bukti_transfer" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 font-semibold">
                    Konfirmasi Pembayaran
                </button>
            </form>
        </div>

        <div class="bg-gray-50 p-6 rounded-lg border border-dashed border-gray-300">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Instruksi Pembayaran</h3>
            <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                <li>Pastikan nominal yang dibayar sesuai dengan tagihan.</li>
                <li>Simpan bukti transfer dalam format JPG atau PNG.</li>
                <li>Proses verifikasi manual memakan waktu 1x24 jam.</li>
                <li>Jika ada kendala, hubungi admin melalui kontak support.</li>
            </ul>
        </div>
    </div>
</div>
@endsection