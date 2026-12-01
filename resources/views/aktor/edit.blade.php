<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <form action="{{ route('aktor.update', $aktor->id) }}" method="post">
        @csrf
        @method('put')

        <div class="mb-3">
            <label class="form-label">Nama Aktor</label>
            <input type="text" name="nama_aktor" class="form-control"
                value="{{ old('nama_aktor', $aktor->nama_aktor) }}">
            @error('nama_aktor')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control"
                value="{{ old('tanggal_lahir', $aktor->tanggal_lahir) }}">
            @error('tanggal_lahir')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Negara</label>
            <input type="text" name="negara" class="form-control"
                value="{{ old('negara', $aktor->negara) }}">
            @error('negara')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-select">
                <option value="Laki-laki" {{ old('jenis_kelamin', $aktor->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', $aktor->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Biografi</label>
            <textarea name="biografi" class="form-control" rows="4">{{ old('biografi', $aktor->biografi) }}</textarea>
            @error('biografi')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Ubah Data</button>
        <a href="{{ route('aktor.index') }}" class="btn btn-secondary">Kembali</a>

    </form>

</x-app>
