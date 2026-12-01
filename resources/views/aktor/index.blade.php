
<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-2 py-2" href="{{ route('aktor.create') }}">
    Tambah Data Aktor
</a>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered border-dark table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>nama_aktor</th>
                <th>tanggal_lahir</th>
                <th>negara</th>
                <th>jenis_kelamin</th>
                <th>biografi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($aktors as $aktor)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $aktor->nama_aktor }}</td>
                    <td>{{ $aktor->tanggal_lahir }}</td>
                    <td>{{ $aktor->negara }}</td>
                    <td>{{ $aktor->jenis_kelamin }}</td>
                    <td>{{ $aktor->biografi }}</td>
                    <td>
                         <a class="btn btn-warning btn-sm"
                              href="{{ route('aktor.edit', $aktor->id) }}">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-app>
