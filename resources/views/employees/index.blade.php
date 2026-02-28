<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan - PT Londo Bell</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-blue-600 shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 bg-white/20 rounded-lg flex items-center justify-center text-white border border-white/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h1 class="text-xl font-bold text-white">PT Londo Bell</h1>
                </div>
                <nav class="flex gap-1">
                    <a href="/"
                        class="px-4 py-2 rounded-lg text-blue-100 hover:bg-white/10 font-medium text-sm transition-all">Dashboard</a>
                    <a href="/employees"
                        class="px-4 py-2 rounded-lg bg-white/20 text-white font-semibold text-sm ring-1 ring-white/30">Data
                        Karyawan</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        @if(session('success'))
        <div
            class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl">
            <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl">
            <p class="font-bold mb-2">Input tidak valid:</p>
            <ul class="list-disc list-inside space-y-1 text-sm">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Header Page -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900">Data Karyawan</h2>
                <p class="text-sm text-gray-500 mt-1">Total {{ $employees->count() }} karyawan terdaftar</p>
            </div>
            <button id="btn-tambah" onclick="document.getElementById('modal-tambah').style.display='flex'"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Karyawan
            </button>
        </div>

        <!-- Tabel -->
        @if($employees->count() > 0)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-blue-50 border-b border-blue-100">
                    <tr>
                        <th class="px-6 py-4 font-bold text-blue-700 uppercase tracking-wider text-xs">No</th>
                        <th class="px-6 py-4 font-bold text-blue-700 uppercase tracking-wider text-xs">Nama</th>
                        <th class="px-6 py-4 font-bold text-blue-700 uppercase tracking-wider text-xs">Umur</th>
                        <th class="px-6 py-4 font-bold text-blue-700 uppercase tracking-wider text-xs">Alamat</th>
                        <th class="px-6 py-4 font-bold text-blue-700 uppercase tracking-wider text-xs">No Telepon</th>
                        <th class="px-6 py-4 font-bold text-blue-700 uppercase tracking-wider text-xs text-center">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($employees as $index => $employee)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-gray-500 font-medium">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-9 h-9 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-sm uppercase shrink-0">
                                    {{ substr($employee->nama, 0, 1) }}
                                </div>
                                <span class="font-semibold text-gray-800">{{ $employee->nama }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $employee->umur }} Tahun</td>
                        <td class="px-6 py-4 text-gray-600">{{ $employee->alamat }}</td>
                        <td class="px-6 py-4 text-gray-600 font-mono">{{ $employee->no_telp }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button
                                    onclick="bukaModalEdit({{ $employee->id }}, '{{ addslashes($employee->nama) }}', {{ $employee->umur }}, '{{ addslashes($employee->alamat) }}', '{{ $employee->no_telp }}')"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 font-semibold text-xs rounded-lg border border-amber-200 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                    Edit
                                </button>
                                <form action="/employee/{{ $employee->id }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus karyawan ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-xs rounded-lg border border-red-200 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm py-20 flex flex-col items-center text-center">
            <div class="w-20 h-20 rounded-full bg-blue-50 flex items-center justify-center mb-5">
                <svg class="w-10 h-10 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Data Karyawan</h3>
            <p class="text-gray-400 mb-6 max-w-sm">Klik tombol "Tambah Karyawan" di atas untuk mulai menambahkan data.
            </p>
        </div>
        @endif

    </main>

    <footer class="border-t border-gray-100 bg-white mt-auto py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between text-sm text-gray-400">
            <span>&copy; {{ date('Y') }} <strong class="text-gray-600">PT Londo Bell</strong></span>
            <span>Sistem Manajemen Karyawan</span>
        </div>
    </footer>

    <!-- MODAL TAMBAH KARYAWAN -->
    <div id="modal-tambah" style="display:none;"
        class="fixed inset-0 z-50 items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative">
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <div class="w-7 h-7 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    Tambah Karyawan Baru
                </h3>
                <button onclick="document.getElementById('modal-tambah').style.display='none'"
                    class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="form-tambah" action="/employee" method="POST" class="px-6 py-5 space-y-4"
                onsubmit="return validasiForm('tambah')">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Nama
                        Lengkap</label>
                    <input type="text" id="tambah-nama" name="nama" value="{{ old('nama') }}"
                        placeholder="contoh: Budi Santoso"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-gray-800">
                    <p id="err-tambah-nama" class="hidden mt-1 text-xs text-red-600 font-medium"></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Umur
                        (Tahun)</label>
                    <input type="number" id="tambah-umur" name="umur" value="{{ old('umur') }}" placeholder="contoh: 25"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-gray-800">
                    <p id="err-tambah-umur" class="hidden mt-1 text-xs text-red-600 font-medium"></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Alamat</label>
                    <textarea id="tambah-alamat" name="alamat" rows="2"
                        placeholder="contoh: Jl. Sudirman No. 10, Jakarta"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-gray-800 resize-none">{{ old('alamat') }}</textarea>
                    <p id="err-tambah-alamat" class="hidden mt-1 text-xs text-red-600 font-medium"></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">No.
                        Telepon</label>
                    <input type="text" id="tambah-no-telp" name="no_telp" value="{{ old('no_telp') }}"
                        placeholder="contoh: 08123456789"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-gray-800 font-mono">
                    <p id="err-tambah-no-telp" class="hidden mt-1 text-xs text-red-600 font-medium"></p>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-tambah').style.display='none'"
                        class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-semibold hover:bg-gray-50 transition-colors">Batal</button>
                    <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition-colors">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT KARYAWAN -->
    <div id="modal-edit" style="display:none;"
        class="fixed inset-0 z-50 items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative">
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <div class="w-7 h-7 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </div>
                    Edit Data Karyawan
                </h3>
                <button onclick="document.getElementById('modal-edit').style.display='none'"
                    class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="form-edit" action="" method="POST" class="px-6 py-5 space-y-4"
                onsubmit="return validasiForm('edit')">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Nama
                        Lengkap</label>
                    <input type="text" id="edit-nama" name="nama"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-gray-800">
                    <p id="err-edit-nama" class="hidden mt-1 text-xs text-red-600 font-medium"></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Umur
                        (Tahun)</label>
                    <input type="number" id="edit-umur" name="umur"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-gray-800">
                    <p id="err-edit-umur" class="hidden mt-1 text-xs text-red-600 font-medium"></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Alamat</label>
                    <textarea id="edit-alamat" name="alamat" rows="2"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-gray-800 resize-none"></textarea>
                    <p id="err-edit-alamat" class="hidden mt-1 text-xs text-red-600 font-medium"></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">No.
                        Telepon</label>
                    <input type="text" id="edit-no-telp" name="no_telp"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-gray-800 font-mono">
                    <p id="err-edit-no-telp" class="hidden mt-1 text-xs text-red-600 font-medium"></p>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-edit').style.display='none'"
                        class="flex-1 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-semibold hover:bg-gray-50 transition-colors">Batal</button>
                    <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        /* =====================================================
           FUNGSI VALIDASI FORM (dipakai oleh tambah & edit)
           ===================================================== */
        function tampilError(id, pesan) {
            const el = document.getElementById(id);
            el.textContent = pesan;
            el.classList.remove('hidden');
        }

        function sembunyikanError(id) {
            const el = document.getElementById(id);
            el.textContent = '';
            el.classList.add('hidden');
        }

        function validasiInput(prefix, nama, umur, alamat, noTelp) {
            let valid = true;
            const noTelpRegex = /^08[0-9]{7,10}$/; // dimulai 08, total 9-12 digit

            // Nama
            sembunyikanError('err-' + prefix + '-nama');
            if (nama.length < 5) {
                tampilError('err-' + prefix + '-nama', 'Nama minimal 5 karakter.');
                valid = false;
            } else if (nama.length > 20) {
                tampilError('err-' + prefix + '-nama', 'Nama maksimal 20 karakter.');
                valid = false;
            }

            // Umur
            sembunyikanError('err-' + prefix + '-umur');
            if (!umur || isNaN(umur)) {
                tampilError('err-' + prefix + '-umur', 'Umur harus berupa angka.');
                valid = false;
            } else if (parseInt(umur) <= 20) {
                tampilError('err-' + prefix + '-umur', 'Umur harus lebih besar dari 20 tahun.');
                valid = false;
            }

            // Alamat
            sembunyikanError('err-' + prefix + '-alamat');
            if (alamat.length < 10) {
                tampilError('err-' + prefix + '-alamat', 'Alamat minimal 10 karakter.');
                valid = false;
            } else if (alamat.length > 40) {
                tampilError('err-' + prefix + '-alamat', 'Alamat maksimal 40 karakter.');
                valid = false;
            }

            // No Telepon
            sembunyikanError('err-' + prefix + '-no-telp');
            if (!noTelpRegex.test(noTelp)) {
                tampilError('err-' + prefix + '-no-telp', 'No. telepon harus diawali 08 dan terdiri dari 9–12 angka (contoh: 0812789).');
                valid = false;
            }

            return valid;
        }

        function validasiForm(prefix) {
            const nama   = document.getElementById(prefix + '-nama').value.trim();
            const umur   = document.getElementById(prefix + '-umur').value.trim();
            const alamat = document.getElementById(prefix + '-alamat').value.trim();
            const noTelp = document.getElementById(prefix + '-no-telp').value.trim();
            return validasiInput(prefix, nama, umur, alamat, noTelp);
        }

        /* ===================================================
           BUKA MODAL EDIT DAN ISI DATA
           =================================================== */
        function bukaModalEdit(id, nama, umur, alamat, noTelp) {
            document.getElementBrm-edit').action = '/employee/' + id;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-umur').value = umur;
            document.getElementById('edit-alamat').value = alamat;
            document.getElementById('edit-no-telp').value = noTelp;
            // Bersihkan semua error sebelumnya saat modal dibuka
            ['edit-nama','edit-umur','edit-alamat','edit-no-telp'].forEach(function(f) {
                sembunyikanError('err-' + f);
            });
            document.getElementById('modal-edit').style.display = 'flex';
        }
    </script>

</body>

</html>