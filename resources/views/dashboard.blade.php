<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                {{-- Logika Tampilan Berdasarkan Role --}}
                
                @if(auth()->user()->role === 'admin')
                    {{-- === TAMPILAN ADMIN === --}}
                    <h3 class="text-lg font-bold mb-4 text-blue-600">Panel Admin</h3>
                    <div class="p-4 bg-blue-50 rounded border border-blue-200">
                        <p>Selamat datang Admin! Silakan kelola User dan Alat.</p>
                        <p class="text-sm text-gray-500 mt-2">(Fitur Admin akan kita buat nanti)</p>
                    </div>

                @elseif(auth()->user()->role === 'petugas')
                    {{-- === TAMPILAN PETUGAS === --}}
                    <h3 class="text-lg font-bold mb-4 text-yellow-600">Panel Petugas</h3>
                    
                    {{-- SEMENTARA KITA KOMENTARI DULU AGAR TIDAK ERROR KARENA FILE BELUM ADA --}}
                    {{-- @livewire('petugas.loan-approval') --}}

                    <div class="p-4 bg-yellow-50 rounded border border-yellow-200">
                        <p>Halo Petugas! Menu Persetujuan Peminjaman akan muncul di sini.</p>
                        <p class="text-sm text-gray-500 mt-2">Kita akan membuat filenya di langkah berikutnya.</p>
                    </div>

                @else
                    {{-- === TAMPILAN PEMINJAM (SISWA) === --}}
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Katalog Peminjaman</h3>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Mode Siswa</span>
                    </div>

                    {{-- Panggil Komponen Livewire Peminjam (YANG SUDAH KITA BUAT) --}}
                    @livewire('peminjam.tool-catalog')
                    
                @endif

            </div>
        </div>
    </div>
</x-app-layout>