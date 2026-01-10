<x-app-layout>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <style>
        .dataTables_wrapper .dataTables_length select { border-radius: 12px; border: 1px solid #e2e8f0; padding: 4px 30px 4px 10px; }
        .dataTables_wrapper .dataTables_filter input { border-radius: 12px; border: 1px solid #e2e8f0; padding: 6px 12px; margin-left: 10px; background: white; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #4f46e5 !important; color: white !important; border: none; border-radius: 10px; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover { background: #818cf8 !important; color: white !important; border: none; border-radius: 10px; }
        table.dataTable thead th { border-bottom: 2px solid #f1f5f9 !important; }
        table.dataTable.no-footer { border-bottom: none !important; }
        #toast-container > .toast-success { background-color: #4f46e5; }
    </style>

    <div class="p-8">
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tighter italic uppercase">Master Data Pendaftar</h1>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Integrasi DataTables AJAX - Fast Response Mode</p>
            </div>
            <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-100">
                <div id="totalBadge" class="px-4 py-2 bg-indigo-50 rounded-xl text-indigo-600 font-black text-xs uppercase italic">
                    Loading Data...
                </div>
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-white p-6">
            <div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-black text-slate-800 uppercase italic">Semua Pendaftar</h1>
        <p class="text-xs text-slate-500 font-bold uppercase tracking-widest">Manajemen Verifikasi Mahasiswa Baru</p>
    </div>
    
    <a href="{{ route('admin.pendaftar.export') }}" class="flex items-center gap-2 px-6 py-3 bg-emerald-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-100">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        Export Excel
    </a>
</div>
            <table id="pendaftarTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-slate-400">
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.2em]">No. Daftar</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.2em]">Mahasiswa</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.2em]">Jalur & Nilai</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.2em]">Status</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-[0.2em] text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    </tbody>
            </table>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Notifikasi Toastr
            toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right" };
            @if(session('success')) toastr.success("{{ session('success') }}"); @endif

            // Inisialisasi DataTable
            const table = $('#pendaftarTable').DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('admin.pendaftar.index') }}",
                    type: 'GET',
                    dataSrc: function (json) {
                        $('#totalBadge').text('Total: ' + json.data.length + ' Pendaftar');
                        return json.data;
                    }
                },
                columns: [
                    { 
                        data: 'no_pendaftaran',
                        render: function(data) {
                            return `<span class="font-black text-indigo-600 italic">${data}</span>`;
                        }
                    },
                    { 
                        data: null,
                        render: function(data, type, row) {
                            let fotoUrl = row.foto ? `/storage/${row.foto}` : '/img/default-avatar.png';
                            return `
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 bg-slate-100 rounded-2xl overflow-hidden border-2 border-white shadow-lg relative group/photo">
                                        <img src="${fotoUrl}" class="h-full w-full object-cover group-hover/photo:scale-110 transition-transform duration-500">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-black text-slate-700 text-sm tracking-tight">${row.user.name}</span>
                                        <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-1">NIK: ${row.nik}</span>
                                    </div>
                                </div>`;
                        }
                    },
                    { 
                        data: null,
                        render: function(data, type, row) {
                            return `
                                <div class="flex flex-col gap-1">
                                    <span class="px-2 py-0.5 bg-purple-50 text-purple-600 rounded-md text-[9px] font-black uppercase border border-purple-100 italic w-fit">
                                        ${row.jalur.nama_jalur}
                                    </span>
                                    <span class="text-xs font-bold text-slate-500 italic">Score: ${row.nilai_rata_un}</span>
                                </div>`;
                        }
                    },
                    { 
                        data: 'status_verifikasi',
                        render: function(data) {
                            if(data == 'Pending') {
                                return `<span class="flex items-center gap-1.5 text-amber-500 font-black text-[10px] uppercase">
                                            <span class="h-1.5 w-1.5 bg-amber-500 rounded-full animate-ping"></span> Pending
                                        </span>`;
                            } else if(data == 'Lulus') {
                                return `<span class="px-3 py-1 bg-emerald-500 text-white rounded-full text-[9px] font-black uppercase tracking-widest shadow-lg shadow-emerald-100">Lulus</span>`;
                            } else {
                                return `<span class="px-3 py-1 bg-red-500 text-white rounded-full text-[9px] font-black uppercase tracking-widest">Gagal</span>`;
                            }
                        }
                    },
                    { 
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row) {
                            return `
                                <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-2 group-hover:translate-x-0">
                                    <a href="/admin/pendaftar/cetak/${row.id}" target="_blank" class="h-9 w-9 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    </a>
                                    <form action="/admin/pendaftar/verifikasi/${row.id}" method="POST" class="form-verifikasi">
                                        @csrf
                                        <input type="hidden" name="status" value="Lulus">
                                        <button type="button" class="btn-verifikasi h-9 w-9 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center hover:bg-emerald-600 hover:text-white transition-all shadow-sm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    </form>
                                    <form action="/admin/pendaftar/verifikasi/${row.id}" method="POST" class="form-verifikasi">
                                        @csrf
                                        <input type="hidden" name="status" value="Tidak Lulus">
                                        <button type="button" class="btn-verifikasi h-9 w-9 bg-red-100 text-red-600 rounded-xl flex items-center justify-center hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </form>
                                </div>`;
                        }
                    }
                ],
                createdRow: function(row, data, dataIndex) {
                    $(row).addClass('hover:bg-slate-50/50 transition-colors group');
                }
            });

            // SweetAlert Pop-up Konfirmasi
            $('#pendaftarTable').on('click', '.btn-verifikasi', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');
                let status = form.find('input[name="status"]').val();
                let color = status == 'Lulus' ? '#10b981' : '#ef4444';

                Swal.fire({
                    title: 'Konfirmasi Verifikasi',
                    text: `Apakah Antum yakin ingin mengubah status menjadi ${status}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: color,
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Proses!',
                    cancelButtonText: 'Batal',
                    borderRadius: '2rem',
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    </script>
</x-app-layout>