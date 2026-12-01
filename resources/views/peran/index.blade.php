<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <table class="table table-bordered border-dark table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Aktor</th>
                <th>Judul Film</th>
                <th>Nama Karakter</th>
                <th>Jenis Peran</th>
                <th>Tahun Film</th>
                <th>Bayaran</th>
                <th>Durasi Kontrak</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($perans as $peran)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $peran->aktor->nama_aktor }}</td>
                    <td>{{ $peran->judul_film }}</td>
                    <td>{{ $peran->nama_karakter }}</td>
                    <td>{{ $peran->jenis_peran }}</td>
                    <td>{{ $peran->tahun_film }}</td>
                    <td>{{ $peran->bayaran }}</td>
                    <td>{{ $peran->durasi_kontrak }}</td>
                    <td>{{ $peran->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-app>