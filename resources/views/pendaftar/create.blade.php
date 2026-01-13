<x-app-layout>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://unpkg.com/@lucide/lucide"></script>

    <div class="max-w-4xl mx-auto py-12 px-6"
  x-data="{
    step: 1,

    // state (pakai old() biar kalau validasi server gagal, data tetap ada)
    nik: @js(old('nik', '')),
    asal_sekolah: @js(old('asal_sekolah', '')),
    jalur_id: @js(old('jalur_id', '')),
    prodi: @js(old('prodi', '')),

    // display (buat review)
    jalur_text: '',
    fotoName: '',
    ijazahName: '',

    // validators
    isNikValid() { return (this.nik || '').length === 16; },
    isSekolahValid() { return (this.asal_sekolah || '').trim().length >= 3; },
    isStep1Valid() { return this.isNikValid() && this.isSekolahValid(); },
    isStep2Valid() { return !!this.jalur_id && !!this.prodi; },
    isStep3Valid() { return !!this.fotoName && !!this.ijazahName; }, // wajib upload 2 file
    canNext() {
      if (this.step === 1) return this.isStep1Valid();
      if (this.step === 2) return this.isStep2Valid();
      if (this.step === 3) return this.isStep3Valid();
      return true;
    },

    next() { if (this.canNext() && this.step < 4) this.step++; },
    prev() { if (this.step > 1) this.step--; }
  }"
>

        
        <div class="mb-12 flex justify-between items-center relative">
            <div class="absolute h-1 w-full bg-slate-800 top-1/2 -translate-y-1/2 z-0"></div>
            <div class="absolute h-1 bg-emerald-500 top-1/2 -translate-y-1/2 z-0 transition-all duration-500" :style="'width: ' + ((step - 1) * 33.33) + '%'"></div>
            
            <template x-for="i in 4">
                <div class="relative z-10 flex flex-col items-center">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center font-black text-xs transition-all duration-500 shadow-xl"
                         :class="step >= i ? 'bg-emerald-500 text-white' : 'bg-slate-900 text-slate-500 border border-slate-700'">
                        <span x-text="i"></span>
                    </div>
                </div>
            </template>
        </div>

        <form method="POST" action="{{ route('pendaftar.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- STEP 1: FORMULIR DATA --}}
            <div x-show="step === 1" x-transition.opacity.duration.500ms class="space-y-8">
                <div class="bg-[#0f172a] rounded-[3rem] p-10 border border-emerald-500/20 shadow-2xl">
                    <div class="mb-8">
                        <h2 class="text-3xl font-black text-white italic uppercase tracking-tighter">01. <span class="text-emerald-500">Formulir</span> Data</h2>
                        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mt-1">Identitas Pribadi & Pendidikan</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[9px] font-black uppercase text-emerald-500 tracking-widest ml-2">NIK / No. Identitas</label>
                           <input
  type="text"
  name="nik"
  x-model="nik"
  inputmode="numeric"
  maxlength="16"
  required
  @input="nik = (nik || '').replace(/[^0-9]/g,'').slice(0,16)"
  :class="(nik && nik.length !== 16) ? 'ring-2 ring-red-500/70 bg-red-500/10' : 'focus:ring-2 focus:ring-emerald-500 bg-[#1e293b]'"
  class="w-full border-none rounded-2xl px-6 py-4 text-white font-bold outline-none transition-all placeholder:text-slate-500"
  placeholder="Masukkan 16 digit NIK"
/>

<p x-show="nik && nik.length !== 16" class="text-[9px] font-black uppercase tracking-widest text-red-400 ml-2">
  ⚠️ NIK harus 16 digit (sekarang: <span x-text="nik.length"></span>)
</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[9px] font-black uppercase text-emerald-500 tracking-widest ml-2">Nama Lengkap</label>
                            <input type="text" name="nama" value="{{ Auth::user()->name }}" class="w-full bg-[#1e293b] border-none rounded-2xl px-6 py-4 text-white font-bold focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-[9px] font-black uppercase text-emerald-500 tracking-widest ml-2">Asal Sekolah</label>
                           <input
  type="text"
  name="asal_sekolah"
  x-model="asal_sekolah"
  required
  minlength="3"
  :class="(asal_sekolah && asal_sekolah.trim().length < 3) ? 'ring-2 ring-red-500/70 bg-red-500/10' : 'focus:ring-2 focus:ring-emerald-500 bg-[#1e293b]'"
  class="w-full border-none rounded-2xl px-6 py-4 text-white font-bold outline-none transition-all placeholder:text-slate-500"
  placeholder="Contoh: SMA Negeri 1 Bandung"
/>

<p x-show="asal_sekolah && asal_sekolah.trim().length < 3" class="text-[9px] font-black uppercase tracking-widest text-red-400 ml-2">
  ⚠️ Asal sekolah minimal 3 karakter
</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- STEP 2: PILIH JALUR & PRODI --}}
            <div x-show="step === 2" x-transition.opacity.duration.500ms class="space-y-8">
                <div class="bg-[#0f172a] rounded-[3rem] p-10 border border-emerald-500/20 shadow-2xl">
                    <div class="mb-8">
                        <h2 class="text-3xl font-black text-white italic uppercase tracking-tighter">02. <span class="text-emerald-500">Pilihan</span> Utama</h2>
                        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mt-1">Tentukan Jalur & Masa Depanmu</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[9px] font-black uppercase text-emerald-500 tracking-widest ml-2">Jalur Seleksi</label>
                            <select
  name="jalur_id"
  x-model="jalur_id"
  required
  @change="
    jalur_text = $event.target.options[$event.target.selectedIndex]?.text || ''
  "
  class="w-full bg-[#1e293b] border-none rounded-2xl px-6 py-4 text-white font-bold focus:ring-2 focus:ring-emerald-500 outline-none"
>
  <option value="">-- Pilih Jalur --</option>
  @foreach($jalurs as $j)
    <option value="{{ $j->id }}">{{ $j->nama_jalur }}</option>
  @endforeach
</select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[9px] font-black uppercase text-emerald-500 tracking-widest ml-2">Program Studi</label>
                            <select
  name="prodi"
  x-model="prodi"
  required
  class="w-full bg-[#1e293b] border-none rounded-2xl px-6 py-4 text-white font-bold focus:ring-2 focus:ring-emerald-500 outline-none"
>
  <option value="">-- Pilih Prodi --</option>
  <option value="Sains & Teknologi">Sains & Teknologi</option>
  <option value="Sosial & Humaniora">Sosial & Humaniora</option>
  <option value="Tahfidz Qur'an">Tahfidz Qur'an</option>
</select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- STEP 3: UPLOAD BERKAS --}}
            <div x-show="step === 3" x-transition.opacity.duration.500ms class="space-y-8">
                <div class="bg-[#0f172a] rounded-[3rem] p-10 border border-emerald-500/20 shadow-2xl text-center">
                    <div class="mb-10">
                        <h2 class="text-3xl font-black text-white italic uppercase tracking-tighter">03. <span class="text-emerald-500">Upload</span> Berkas</h2>
                        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mt-1">Dokumen Pendukung (Format JPG/PNG)</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="group relative">
                            <div class="p-8 border-2 border-dashed border-emerald-500/20 rounded-3xl group-hover:border-emerald-500/50 transition-all">
                                <i data-lucide="image" class="w-10 h-10 text-emerald-500 mx-auto mb-4"></i>
                                <p class="text-[9px] font-black uppercase text-white mb-2">Pas Foto (3x4)</p>
                        <input
  type="file"
  name="foto"
  required
  accept="image/png,image/jpeg"
  @change="fotoName = $event.target.files?.[0]?.name || ''"
  class="w-full text-[10px] text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-emerald-500 file:text-white file:font-black"
/>
<p x-show="fotoName" class="mt-3 text-[10px] text-emerald-200 font-bold">
  File: <span x-text="fotoName"></span>
</p>

                            </div>
                        </div>
                        <div class="group relative">
                            <div class="p-8 border-2 border-dashed border-emerald-500/20 rounded-3xl group-hover:border-emerald-500/50 transition-all">
                                <i data-lucide="file-text" class="w-10 h-10 text-emerald-500 mx-auto mb-4"></i>
                                <p class="text-[9px] font-black uppercase text-white mb-2">Ijazah / SKL</p>
                               <input
  type="file"
  name="ijazah"
  required
  accept="application/pdf,image/png,image/jpeg"
  @change="ijazahName = $event.target.files?.[0]?.name || ''"
  class="w-full text-[10px] text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-emerald-500 file:text-white file:font-black"
/>
<p x-show="ijazahName" class="mt-3 text-[10px] text-emerald-200 font-bold">
  File: <span x-text="ijazahName"></span>
</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- STEP 4: REVIEW & KIRIM --}}
<div x-show="step === 4" x-transition.opacity.duration.500ms class="space-y-8">
  <div class="relative overflow-hidden rounded-[3rem] border border-emerald-300/20 bg-gradient-to-br from-emerald-600 via-emerald-600 to-emerald-800 shadow-2xl shadow-emerald-900/40">
    {{-- Glow ornaments --}}
    <div class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-white/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-black/10 blur-3xl"></div>

    <div class="relative z-10 p-10 md:p-12">
      {{-- Header --}}
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="flex items-center gap-4">
          <div class="h-14 w-14 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center shadow-lg">
            <i data-lucide="shield-check" class="w-7 h-7 text-white"></i>
          </div>
          <div>
            <h2 class="text-3xl md:text-4xl font-black italic uppercase tracking-tighter text-white">
              Final <span class="text-emerald-950">Review</span>
            </h2>
            <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.35em] text-white/80">
              Periksa ringkasan sebelum mengirim pendaftaran
            </p>
          </div>
        </div>

        {{-- Status badge --}}
        <div class="flex items-center gap-2 rounded-2xl bg-black/10 border border-white/15 px-4 py-3">
          <span class="inline-flex h-2.5 w-2.5 rounded-full bg-lime-300 shadow-[0_0_0_6px_rgba(163,230,53,0.15)]"></span>
          <span class="text-[10px] font-black uppercase tracking-[0.25em] text-white/90">
            Siap dikirim
          </span>
        </div>
      </div>

      {{-- Content --}}
      <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- LEFT: Ringkasan utama --}}
        <div class="lg:col-span-2 space-y-6">
          {{-- Identitas --}}
          <div class="rounded-3xl bg-white/10 border border-white/15 p-6">
            <div class="flex items-center justify-between">
              <p class="text-[10px] font-black uppercase tracking-[0.28em] text-white/80">Identitas</p>
              <span class="text-[10px] font-black uppercase tracking-widest text-emerald-950 bg-white/20 px-3 py-1 rounded-full">
                Step 1
              </span>
            </div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="rounded-2xl bg-black/10 border border-white/10 p-4">
                <p class="text-[9px] font-black uppercase tracking-widest text-white/60">Nama</p>
                <p class="mt-1 text-sm font-extrabold text-white">{{ Auth::user()->name }}</p>
              </div>

              <div class="rounded-2xl bg-black/10 border border-white/10 p-4">
                <p class="text-[9px] font-black uppercase tracking-widest text-white/60">NIK</p>
                <p class="mt-1 text-sm font-extrabold text-white" x-text="nik || '-'"></p>
              </div>

              <div class="md:col-span-2 rounded-2xl bg-black/10 border border-white/10 p-4">
                <p class="text-[9px] font-black uppercase tracking-widest text-white/60">Asal Sekolah</p>
                <p class="mt-1 text-sm font-extrabold text-white" x-text="asal_sekolah || '-'"></p>
              </div>
            </div>
          </div>

          {{-- Pilihan Utama --}}
          <div class="rounded-3xl bg-white/10 border border-white/15 p-6">
            <div class="flex items-center justify-between">
              <p class="text-[10px] font-black uppercase tracking-[0.28em] text-white/80">Pilihan Utama</p>
              <span class="text-[10px] font-black uppercase tracking-widest text-emerald-950 bg-white/20 px-3 py-1 rounded-full">
                Step 2
              </span>
            </div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="rounded-2xl bg-black/10 border border-white/10 p-4">
                <p class="text-[9px] font-black uppercase tracking-widest text-white/60">Jalur Seleksi</p>
                <p class="mt-1 text-sm font-extrabold text-white" x-text="jalur_text || '-'"></p>
              </div>

              <div class="rounded-2xl bg-black/10 border border-white/10 p-4">
                <p class="text-[9px] font-black uppercase tracking-widest text-white/60">Program Studi</p>
                <p class="mt-1 text-sm font-extrabold text-white" x-text="prodi || '-'"></p>
              </div>
            </div>
          </div>

          {{-- Upload Berkas --}}
          <div class="rounded-3xl bg-white/10 border border-white/15 p-6">
            <div class="flex items-center justify-between">
              <p class="text-[10px] font-black uppercase tracking-[0.28em] text-white/80">Upload Berkas</p>
              <span class="text-[10px] font-black uppercase tracking-widest text-emerald-950 bg-white/20 px-3 py-1 rounded-full">
                Step 3
              </span>
            </div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="rounded-2xl bg-black/10 border border-white/10 p-4">
                <div class="flex items-center gap-2">
                  <i data-lucide="image" class="w-4 h-4 text-white/80"></i>
                  <p class="text-[9px] font-black uppercase tracking-widest text-white/60">Pas Foto</p>
                </div>
                <p class="mt-2 text-sm font-extrabold text-white break-words" x-text="fotoName || '-'"></p>
              </div>

              <div class="rounded-2xl bg-black/10 border border-white/10 p-4">
                <div class="flex items-center gap-2">
                  <i data-lucide="file-text" class="w-4 h-4 text-white/80"></i>
                  <p class="text-[9px] font-black uppercase tracking-widest text-white/60">Ijazah / SKL</p>
                </div>
                <p class="mt-2 text-sm font-extrabold text-white break-words" x-text="ijazahName || '-'"></p>
              </div>
            </div>
          </div>
        </div>

        {{-- RIGHT: Konfirmasi + Submit --}}
        <div class="space-y-6">
          {{-- Checklist konfirmasi --}}
          <div class="rounded-3xl bg-white/10 border border-white/15 p-6">
            <p class="text-[10px] font-black uppercase tracking-[0.28em] text-white/80">Konfirmasi</p>
            <p class="mt-2 text-[11px] text-white/75 leading-relaxed">
              Centang untuk menyatakan data yang diisi sudah benar dan dapat dipertanggungjawabkan.
            </p>

            <div class="mt-4 space-y-3">
              <label class="flex items-start gap-3 rounded-2xl bg-black/10 border border-white/10 p-4 cursor-pointer hover:bg-black/15 transition">
                <input type="checkbox" x-model="agree1" class="mt-1 h-4 w-4 rounded border-white/20 bg-white/10 text-emerald-200 focus:ring-0">
                <span class="text-[11px] font-bold text-white/85 leading-relaxed">
                  Saya menyatakan data identitas dan pendidikan yang diisi adalah benar.
                </span>
              </label>

              <label class="flex items-start gap-3 rounded-2xl bg-black/10 border border-white/10 p-4 cursor-pointer hover:bg-black/15 transition">
                <input type="checkbox" x-model="agree2" class="mt-1 h-4 w-4 rounded border-white/20 bg-white/10 text-emerald-200 focus:ring-0">
                <span class="text-[11px] font-bold text-white/85 leading-relaxed">
                  Saya menyetujui berkas yang diunggah sesuai ketentuan PMB dan siap diverifikasi.
                </span>
              </label>
            </div>

            <div class="mt-4 rounded-2xl bg-white/10 border border-white/10 p-4">
              <p class="text-[9px] font-black uppercase tracking-widest text-white/60">Status</p>
              <p class="mt-1 text-sm font-extrabold text-white">Menunggu Verifikasi Admin</p>
            </div>
          </div>

          {{-- Submit --}}
          <button
            type="submit"
            :disabled="!(agree1 && agree2)"
            :class="(agree1 && agree2)
              ? 'bg-slate-900 hover:bg-white hover:text-slate-900 shadow-2xl'
              : 'bg-slate-900/50 opacity-60 cursor-not-allowed'"
            class="w-full py-6 text-white font-black uppercase tracking-[0.35em] rounded-[2rem] transition-all duration-500 text-[10px] border border-white/10"
          >
            Kirim Pendaftaran
          </button>

          <p class="text-center text-[10px] font-bold uppercase tracking-widest text-white/70">
            Pastikan semua data sudah benar sebelum dikirim
          </p>
        </div>
      </div>
    </div>
  </div>
</div>


            <div class="mt-10 flex justify-between gap-4">
  <button
    type="button"
    x-show="step > 1"
    @click="prev()"
    class="px-10 py-5 bg-white/5 border border-white/10 text-white font-black uppercase tracking-widest rounded-2xl hover:bg-white hover:text-black transition-all text-[10px]"
  >
    KEMBALI
  </button>

  <button
    type="button"
    x-show="step < 4"
    @click="next()"
    :disabled="!canNext()"
    :class="canNext()
      ? 'bg-emerald-600 hover:bg-emerald-500 shadow-xl shadow-emerald-900/40'
      : 'bg-slate-700 opacity-50 cursor-not-allowed'"
    class="ml-auto px-10 py-5 text-white font-black uppercase tracking-widest rounded-2xl transition-all text-[10px]"
  >
    LANJUTKAN
  </button>
</div>

<p class="mt-4 text-center text-[10px] font-bold uppercase tracking-widest text-slate-500">
  <span x-show="step===1 && !isStep1Valid()">Lengkapi NIK (16 digit) & asal sekolah dulu.</span>
  <span x-show="step===2 && !isStep2Valid()">Pilih jalur seleksi & program studi dulu.</span>
  <span x-show="step===3 && !isStep3Valid()">Upload pas foto & ijazah/SKL dulu.</span>
</p>

        </form>
    </div>

    <script>lucide.createIcons();</script>
</x-app-layout>