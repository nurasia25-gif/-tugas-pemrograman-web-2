
<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <form action="{{ route('peran.update', $peran->id) }}" method="post">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Aktor</label>
            <select name="aktor_id" class="form-select">
                <option value="">Pilih Aktor</option>
                @foreach ($aktors as $aktor)
                    <option value="{{ $aktor->id }}"
                        {{ old('aktor_id', $peran->aktor_id) == $aktor->id ? 'selected' : '' }}>
                        {{ $aktor->nama_aktor }}
                    </option>
                @endforeach
            </select>
            @error('aktor_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Judul Film</label>
            <input type="text" name="judul_film" class="form-control"
                value="{{ old('judul_film', $peran->judul_film) }}">
            @error('judul_film')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Karakter</label>
            <input type="text" name="nama_karakter" class="form-control"
                value="{{ old('nama_karakter', $peran->nama_karakter) }}">
            @error('nama_karakter')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Peran</label>
            <select name="jenis_peran" class="form-select">
                <option value="">Pilih Jenis Peran</option>
                <option value="Utama" {{ old('jenis_peran', $peran->jenis_peran) == 'Utama' ? 'selected' : '' }}>Utama</option>
                <option value="Pendukung" {{ old('jenis_peran', $peran->jenis_peran) == 'Pendukung' ? 'selected' : '' }}>Pendukung</option>
            </select>
            @error('jenis_peran')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Film</label>
            <input type="number" name="tahun_film" class="form-control"
                value="{{ old('tahun_film', $peran->tahun_film) }}">
            @error('tahun_film')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Bayaran</label>
            <input type="number" name="bayaran" class="form-control"
                value="{{ old('bayaran', $peran->bayaran) }}">
            @error('bayaran')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Durasi Kontrak</label>
            <input type="text" name="durasi_kontrak" class="form-control"
                value="{{ old('durasi_kontrak', $peran->durasi_kontrak) }}">
            @error('durasi_kontrak')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Pilih Status</option>
                <option value="Aktif" {{ old('status', $peran->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Selesai" {{ old('status', $peran->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            @error('status')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('peran.index') }}" class="btn btn-secondary">Kembali</a>

    </form>

</x-app>
