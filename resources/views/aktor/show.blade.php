<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-2 py-2" href="{{ route('aktor.index') }}">
        Kembali
    </a>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Aktor</h5>
            <p class="card-text"><strong>Nama Aktor:</strong> {{ $aktor->nama_aktor }}</p>
            <p class="card-text"><strong>Tanggal Lahir:</strong> {{ $aktor->tanggal_lahir }}</p>
            <p class="card-text"><strong>Negara:</strong> {{ $aktor->negara }}</p>
            <p class="card-text"><strong>Jenis Kelamin:</strong> {{ $aktor->jenis_kelamin }}</p>
            <p class="card-text"><strong>Biografi:</strong> {{ $aktor->biografi }}</p>
        </div>
    </div>

</x-app>