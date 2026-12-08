@extends('layouts.admin')

@section('title', 'Validasi Vendor - Admin Sakura')

@section('content')
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Validasi Vendor</h1>
            <p class="text-slate-500 text-sm mt-1">Periksa pengajuan dokumen perusahaan dan setujui atau tolak vendor.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs">
            @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'unverified' => 'Unverified', 'all' => 'Semua'] as $key => $label)
                <a href="{{ route('admin.verification.index', ['status' => $key]) }}"
                   class="px-3.5 py-2 rounded-lg border font-medium transition-colors {{ $statusFilter === $key ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    {{ $label }} ({{ $counts[$key] ?? 0 }})
                </a>
            @endforeach
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl mb-6 shadow-sm text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-6 shadow-sm text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4">Perusahaan / Brand</th>
                    <th class="px-6 py-4">Pemilik / Akun</th>
                    <th class="px-6 py-4">Kontak WA</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($vendors as $vendor)
                @php
                    $statusVal = $vendor->verification_status->value;
                @endphp
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $vendor->brand_name }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $vendor->user->name }}</div>
                        <div class="text-xs text-slate-400">{{ $vendor->user->email }}</div>
                    </td>
                    <td class="px-6 py-4">{{ $vendor->business_whatsapp ?? $vendor->user->whatsapp ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase
                            {{ $statusVal === 'approved' ? 'bg-green-100 text-green-800' : ($statusVal === 'pending' ? 'bg-amber-100 text-amber-800' : ($statusVal === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-600')) }}">
                            {{ $statusVal }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.verification.show', $vendor) }}" class="inline-block bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-medium">
                            Detail
                        </a>
                        <button type="button" onclick="openModal({{ $vendor->id }})" class="bg-brown hover:bg-darkbrown text-white px-4 py-1.5 rounded-lg text-xs font-medium transition-colors shadow-sm">
                            Periksa Dokumen
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-400">Tidak ada data vendor pada kategori ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Detail Vendor -->
    @foreach($vendors as $vendor)
    @php
        $latestVerification = $vendor->latestVerification;
    @endphp
    <div id="modal-{{ $vendor->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal({{ $vendor->id }})"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl">

                <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Dokumen Verifikasi: {{ $vendor->brand_name }}</h3>
                    <button type="button" onclick="closeModal({{ $vendor->id }})" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <div class="px-6 py-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3 text-sm">
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Status Saat Ini</p>
                                <p class="font-bold uppercase text-slate-800">{{ $vendor->verification_status->value }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">NIB / NPWP</p>
                                <p class="font-semibold text-slate-800">{{ $vendor->nib ?? '-' }} / {{ $vendor->npwp ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Rekening</p>
                                <p class="font-semibold text-slate-800">{{ $vendor->bank_name ?? '-' }} - {{ $vendor->bank_account_number ?? '-' }} ({{ $vendor->bank_account_holder ?? '-' }})</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">WhatsApp Bisnis</p>
                                <p class="font-semibold text-slate-800">{{ $vendor->business_whatsapp ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Alamat Studio</p>
                                <p class="font-semibold text-slate-800">{{ $vendor->address ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <p class="text-xs text-slate-500 font-medium mb-1">File Dokumen Terunggah</p>

                            @if($latestVerification && $latestVerification->details->isNotEmpty())
                                @foreach($latestVerification->details as $detail)
                                    <a href="{{ route('admin.verification.document', ['vendor' => $vendor->id, 'type' => $detail->id]) }}" target="_blank" class="flex items-center justify-between gap-3 p-3 bg-slate-50 hover:bg-slate-100 rounded-xl border border-slate-200 transition-colors">
                                        <div>
                                            <span class="text-sm font-medium text-slate-700 block">{{ $detail->document?->name ?? 'Dokumen' }}</span>
                                            <span class="text-[11px] text-slate-400">{{ $detail->original_name ?? 'file' }}</span>
                                        </div>
                                        <span class="text-xs font-semibold text-brown">Buka</span>
                                    </a>
                                @endforeach
                            @else
                                @if($vendor->ktp_file)
                                    <a href="{{ route('admin.verification.document', ['vendor' => $vendor->id, 'type' => 'ktp']) }}" target="_blank" class="block p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm">Foto e-KTP</a>
                                @endif
                                @if($vendor->selfie_ktp_file)
                                    <a href="{{ route('admin.verification.document', ['vendor' => $vendor->id, 'type' => 'selfie']) }}" target="_blank" class="block p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm">Selfie e-KTP</a>
                                @endif
                                @if($vendor->office_photo_file)
                                    <a href="{{ route('admin.verification.document', ['vendor' => $vendor->id, 'type' => 'office']) }}" target="_blank" class="block p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm">Foto Kantor</a>
                                @endif
                                @if(!$vendor->ktp_file && !$vendor->selfie_ktp_file && !$vendor->office_photo_file)
                                    <p class="text-xs text-slate-400 italic">Belum ada dokumen yang diunggah.</p>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-200">
                        <form action="{{ route('admin.verification.reject', $vendor->id) }}" method="POST" class="mb-4">
                            @csrf
                            <label class="text-xs font-semibold text-red-600 block mb-2">Alasan Penolakan (Wajib diisi jika menolak)</label>
                            <textarea name="rejection_reason" rows="2" required class="w-full bg-red-50 border border-red-200 rounded-xl px-4 py-2 text-sm focus:ring-red-500 focus:border-red-500 placeholder-red-300" placeholder="Contoh: Dokumen NIB belum terbaca jelas, silakan unggah ulang."></textarea>
                            <button type="submit" class="mt-2 bg-white text-red-600 border border-red-200 hover:bg-red-50 px-4 py-2 rounded-lg text-xs font-medium transition-colors">
                                Tolak Pengajuan
                            </button>
                        </form>

                        <form action="{{ route('admin.verification.approve', $vendor->id) }}" method="POST" class="flex justify-end">
                            @csrf
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 px-6 rounded-xl transition-all shadow-sm text-sm">
                                Setujui & Verifikasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@endsection

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById('modal-' + id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById('modal-' + id).classList.add('hidden');
    }
</script>
@endpush
