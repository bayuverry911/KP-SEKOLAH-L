<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Guru - SMP Djojoredjo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-[#EAF0F6] font-sans text-slate-800 antialiased overflow-x-hidden">

    <div class="flex min-h-screen relative">
        @include('layouts.partials.sidebar')

        <main class="flex-1 flex flex-col min-w-0 overflow-y-auto min-h-screen">
            <header class="bg-[#EAF0F6]/90 backdrop-blur-md sticky top-0 z-20 px-4 sm:px-8 py-3.5 flex justify-between items-center gap-3 border-b border-slate-200/50 lg:border-none">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="mobileSidebarBtn" aria-label="Buka Menu"
                        class="lg:hidden text-slate-600 hover:text-slate-900 p-2 rounded-xl bg-white shadow-sm border border-slate-200/60 transition shrink-0">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <h1 class="text-[11px] sm:text-xs font-bold text-slate-400 uppercase tracking-widest truncate">
                        MASTER DATA • EDIT GURU
                    </h1>
                </div>
                <a href="{{ route('admin.guru.index') }}"
                   class="px-3.5 py-2 bg-white hover:bg-slate-50 rounded-xl shadow-sm border border-slate-200/60 text-xs font-bold text-slate-600 inline-flex items-center gap-1.5 transition shrink-0">
                    <i class="fa-solid fa-arrow-left text-[#19A389]"></i> Kembali
                </a>
            </header>

            <div class="px-4 sm:px-8 pb-8 pt-2 flex-1">
                <div class="max-w-3xl mx-auto space-y-5 sm:space-y-6">

                    <div class="rounded-3xl bg-gradient-to-r from-[#19A389] to-[#0D6353] text-white p-5 sm:p-6 shadow-xl flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] uppercase tracking-widest text-white/75 font-semibold">Pembaruan Data</p>
                            <h2 class="text-xl sm:text-2xl font-extrabold mt-0.5 truncate">Edit Data Guru</h2>
                            <p class="text-xs text-white/80 mt-0.5 truncate">Perbarui informasi untuk <b>{{ $guru->nama }}</b></p>
                        </div>
                    </div>

                    <div class="bg-white p-5 sm:p-8 rounded-3xl shadow-xl border border-slate-100">
                        @if ($errors->any())
                            <div role="alert" class="mb-5 p-4 bg-rose-50 border border-rose-300 text-rose-800 text-xs rounded-2xl">
                                <p class="font-bold mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Peringatan! Periksa kembali isian berikut:</p>
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form id="formGuruEdit" action="{{ route('admin.guru.update', $guru->id) }}" method="POST" class="space-y-4 sm:space-y-5" novalidate>
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-1.5">
                                    Hubungkan ke Akun Login Guru <span class="text-slate-400 font-normal normal-case">(Opsional)</span>
                                </label>
                                <select name="user_id"
                                    class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-base sm:text-xs text-slate-700 focus:outline-none focus:border-[#19A389] focus:bg-white transition">
                                    <option value="">-- Tidak Terhubung ke Akun --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $guru->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="namaGuruEdit" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-1.5">
                                    Nama Lengkap Guru <span class="text-rose-500">*</span>
                                </label>
                                <input id="namaGuruEdit" type="text" name="nama" value="{{ old('nama', $guru->nama) }}" required
                                    class="w-full p-3 bg-slate-50 border {{ $errors->has('nama') ? 'border-rose-400' : 'border-slate-200' }} rounded-xl text-base sm:text-xs text-slate-800 focus:outline-none focus:border-[#19A389] focus:bg-white transition"
                                    placeholder="Nama lengkap beserta gelar">
                                <p id="errNamaGuruEdit" class="hidden text-[11px] text-rose-600 font-semibold mt-1"></p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="nuptkGuruEdit" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-1.5">
                                        NUPTK <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="nuptkGuruEdit" type="text" name="nuptk" inputmode="numeric" pattern="[0-9]*"
                                        value="{{ old('nuptk', $guru->nuptk ?? $guru->nip) }}" required
                                        class="w-full p-3 bg-slate-50 border {{ $errors->has('nuptk') ? 'border-rose-400' : 'border-slate-200' }} rounded-xl text-base sm:text-xs font-mono text-slate-800 focus:outline-none focus:border-[#19A389] focus:bg-white transition"
                                        placeholder="Hanya angka (0-9)">
                                    <p id="errNuptkGuruEdit" class="hidden text-[11px] text-rose-600 font-semibold mt-1"></p>
                                </div>
                                <div>
                                    <label for="jkGuruEdit" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-1.5">
                                        Jenis Kelamin <span class="text-rose-500">*</span>
                                    </label>
                                    <select id="jkGuruEdit" name="jenis_kelamin" required
                                        class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-base sm:text-xs text-slate-700 focus:outline-none focus:border-[#19A389] focus:bg-white transition">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    <p id="errJkGuruEdit" class="hidden text-[11px] text-rose-600 font-semibold mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="mapelGuruEdit" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-1.5">
                                        Mata Pelajaran <span class="text-rose-500">*</span>
                                    </label>
                                    <select id="mapelGuruEdit" name="mata_pelajaran" required
                                        class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-base sm:text-xs text-slate-700 focus:outline-none focus:border-[#19A389] focus:bg-white transition">
                                        <option value="">-- Pilih Mata Pelajaran --</option>
                                        @if(isset($mapels) && count($mapels) > 0)
                                            @foreach($mapels as $mapel)
                                                @php $namaMapel = $mapel->nama_mapel ?? $mapel->nama; @endphp
                                                <option value="{{ $namaMapel }}" {{ old('mata_pelajaran', $guru->mata_pelajaran) == $namaMapel ? 'selected' : '' }}>
                                                    {{ $namaMapel }}
                                                </option>
                                            @endforeach
                                        @else
                                            <option value="Bahasa Indonesia" {{ old('mata_pelajaran', $guru->mata_pelajaran) == 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                                            <option value="Matematika" {{ old('mata_pelajaran', $guru->mata_pelajaran) == 'Matematika' ? 'selected' : '' }}>Matematika</option>
                                            <option value="Bahasa Inggris" {{ old('mata_pelajaran', $guru->mata_pelajaran) == 'Bahasa Inggris' ? 'selected' : '' }}>Bahasa Inggris</option>
                                            <option value="IPA" {{ old('mata_pelajaran', $guru->mata_pelajaran) == 'IPA' ? 'selected' : '' }}>IPA</option>
                                        @endif
                                    </select>
                                    <p id="errMapelGuruEdit" class="hidden text-[11px] text-rose-600 font-semibold mt-1"></p>
                                </div>

                                <div>
                                    <label for="telpGuruEdit" class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-1.5">
                                        No. Telepon / WhatsApp <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="telpGuruEdit" type="tel" name="no_telepon" inputmode="numeric" value="{{ old('no_telepon', $guru->no_telepon) }}" required
                                        class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-base sm:text-xs text-slate-800 focus:outline-none focus:border-[#19A389] focus:bg-white transition"
                                        placeholder="0812xxxxxxxx">
                                    <p id="errTelpGuruEdit" class="hidden text-[11px] text-rose-600 font-semibold mt-1"></p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wide mb-2">
                                    Kelas Mengajar <span class="text-slate-400 font-normal normal-case">(Bisa Pilih Lebih Dari Satu)</span>
                                </label>
                                @php
                                    $savedKelas = old('kelas', $guru->kelas);
                                    if (is_string($savedKelas)) {
                                        $savedKelas = array_map('trim', explode(',', $savedKelas));
                                    } elseif (!is_array($savedKelas)) {
                                        $savedKelas = [];
                                    }
                                @endphp
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5 p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                    @if(isset($kelases) && count($kelases) > 0)
                                        @foreach($kelases as $kelas)
                                            @php $namaKls = $kelas->nama_kelas ?? $kelas->nama; @endphp
                                            <label class="flex items-center gap-2.5 cursor-pointer text-xs font-semibold text-slate-700 bg-white p-2.5 rounded-xl border border-slate-200 hover:border-[#19A389] transition select-none">
                                                <input type="checkbox" name="kelas[]" value="{{ $namaKls }}" {{ in_array($namaKls, $savedKelas) ? 'checked' : '' }}
                                                    class="w-4 h-4 rounded text-[#19A389] focus:ring-[#19A389] accent-[#19A389]">
                                                <span>{{ $namaKls }}</span>
                                            </label>
                                        @endforeach
                                    @else
                                        @foreach(['7A', '8A', '9A'] as $defaultKls)
                                            <label class="flex items-center gap-2.5 cursor-pointer text-xs font-semibold text-slate-700 bg-white p-2.5 rounded-xl border border-slate-200 hover:border-[#19A389] transition select-none">
                                                <input type="checkbox" name="kelas[]" value="{{ $defaultKls }}" {{ in_array($defaultKls, $savedKelas) ? 'checked' : '' }}
                                                    class="w-4 h-4 rounded text-[#19A389] focus:ring-[#19A389] accent-[#19A389]">
                                                <span>{{ $defaultKls }}</span>
                                            </label>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            <div class="pt-5 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 sm:gap-3">
                                <a href="{{ route('admin.guru.index') }}"
                                    class="w-full sm:w-auto text-center px-5 py-3 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                                    Batal
                                </a>
                                <button type="submit"
                                    class="w-full sm:w-auto justify-center px-6 py-3 bg-[#19A389] hover:bg-[#138A73] active:bg-[#0D6353] text-white rounded-xl text-xs font-extrabold shadow-md transition inline-flex items-center gap-2">
                                    <i class="fa-solid fa-floppy-disk"></i> Perbarui Data
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const form = document.getElementById('formGuruEdit');
            const nuptkInput = document.getElementById('nuptkGuruEdit');
            const errNuptk = document.getElementById('errNuptkGuruEdit');
            const namaInput = document.getElementById('namaGuruEdit');
            const errNama = document.getElementById('errNamaGuruEdit');
            const jkInput = document.getElementById('jkGuruEdit');
            const errJk = document.getElementById('errJkGuruEdit');
            const mapelInput = document.getElementById('mapelGuruEdit');
            const errMapel = document.getElementById('errMapelGuruEdit');
            const telpInput = document.getElementById('telpGuruEdit');
            const errTelp = document.getElementById('errTelpGuruEdit');

            function setFieldError(input, errEl, message) {
                if (message) {
                    input.classList.remove('border-slate-200');
                    input.classList.add('border-rose-500', 'bg-rose-50/40');
                    if (errEl) {
                        errEl.textContent = message;
                        errEl.classList.remove('hidden');
                    }
                } else {
                    input.classList.remove('border-rose-500', 'bg-rose-50/40');
                    input.classList.add('border-slate-200');
                    if (errEl) {
                        errEl.textContent = '';
                        errEl.classList.add('hidden');
                    }
                }
            }

            function checkNuptkRealtime(showAlertOnLetter = true) {
                const val = nuptkInput.value;
                if (val !== '' && /[^0-9]/.test(val)) {
                    setFieldError(nuptkInput, errNuptk, 'NUPTK hanya boleh berisi angka (0-9), tidak boleh ada huruf atau karakter lain.');
                    if (showAlertOnLetter && !nuptkInput.dataset.alertedLetter) {
                        nuptkInput.dataset.alertedLetter = '1';
                        Swal.fire({
                            title: 'Format NUPTK Tidak Valid',
                            text: 'NUPTK hanya boleh berisi angka saja (0-9). Huruf tidak diperbolehkan.',
                            icon: 'warning',
                            confirmButtonColor: '#19A389',
                            confirmButtonText: 'Mengerti'
                        });
                    }
                    return false;
                }
                nuptkInput.dataset.alertedLetter = '';
                setFieldError(nuptkInput, errNuptk, '');
                return true;
            }

            nuptkInput.addEventListener('input', () => checkNuptkRealtime(true));
            namaInput.addEventListener('input', () => namaInput.value.trim() !== '' && setFieldError(namaInput, errNama, ''));
            jkInput.addEventListener('change', () => jkInput.value.trim() !== '' && setFieldError(jkInput, errJk, ''));
            mapelInput.addEventListener('change', () => mapelInput.value.trim() !== '' && setFieldError(mapelInput, errMapel, ''));
            telpInput.addEventListener('input', () => telpInput.value.trim() !== '' && setFieldError(telpInput, errTelp, ''));

            form.addEventListener('submit', function (e) {
                const masalah = [];
                const nuptkVal = nuptkInput.value.trim();

                if (namaInput.value.trim() === '') {
                    setFieldError(namaInput, errNama, 'Nama lengkap guru tidak boleh kosong.');
                    masalah.push('Nama lengkap guru masih kosong.');
                } else {
                    setFieldError(namaInput, errNama, '');
                }

                if (nuptkVal === '') {
                    setFieldError(nuptkInput, errNuptk, 'NUPTK tidak boleh kosong dan harus berupa angka.');
                    masalah.push('NUPTK masih kosong.');
                } else if (/[^0-9]/.test(nuptkVal)) {
                    setFieldError(nuptkInput, errNuptk, 'NUPTK hanya boleh berisi angka (0-9), huruf tidak diperbolehkan.');
                    masalah.push('NUPTK mengandung huruf atau bukan angka.');
                } else {
                    setFieldError(nuptkInput, errNuptk, '');
                }

                if (jkInput.value.trim() === '') {
                    setFieldError(jkInput, errJk, 'Jenis kelamin tidak boleh kosong.');
                    masalah.push('Jenis kelamin belum dipilih.');
                } else {
                    setFieldError(jkInput, errJk, '');
                }

                if (mapelInput.value.trim() === '') {
                    setFieldError(mapelInput, errMapel, 'Mata pelajaran tidak boleh kosong.');
                    masalah.push('Mata pelajaran belum dipilih.');
                } else {
                    setFieldError(mapelInput, errMapel, '');
                }

                if (telpInput.value.trim() === '') {
                    setFieldError(telpInput, errTelp, 'No. telepon / WhatsApp tidak boleh kosong.');
                    masalah.push('No. telepon / WhatsApp masih kosong.');
                } else {
                    setFieldError(telpInput, errTelp, '');
                }

                if (masalah.length > 0) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Perubahan Tidak Bisa Disimpan',
                        html: '<ul class="text-left list-disc pl-5 space-y-1 text-xs">' + masalah.map(m => `<li>${m}</li>`).join('') + '</ul>',
                        icon: 'error',
                        confirmButtonColor: '#19A389',
                        confirmButtonText: 'Perbaiki Sekarang'
                    });
                }
            });
        })();
    </script>
</body>
</html>