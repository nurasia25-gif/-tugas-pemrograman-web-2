<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-2 py-2" href="{{ route('peran.index') }}">
        Kembali
    </a>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Peran</h5>

            <p class="card-text"><strong>Nama Aktor:</strong> {{ $peran->aktor->nama_aktor }}</p>
            <p class="card-text"><strong>Judul Film:</strong> {{ $peran->judul_film }}</p>
            <p class="card-text"><strong>Nama Karakter:</strong> {{ $peran->nama_karakter }}</p>
            <p class="card-text"><strong>Jenis Peran:</strong> {{ $peran->jenis_peran }}</p>
            <p class="card-text"><strong>Tahun Film:</strong> {{ $peran->tahun_film }}</p>
            <p class="card-text"><strong>Bayaran:</strong> {{ $peran->bayaran }}</p>
            <p class="card-text"><strong>Durasi Kontrak:</strong> {{ $peran->durasi_kontrak }}</p>
            <p class="card-text"><strong>Status:</strong> {{ $peran->status }}</p>

        </div>
    </div>

</x-app>