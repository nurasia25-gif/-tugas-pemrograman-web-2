<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

@if (session('success'))
    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>
@endif


<a class="btn btn-primary my-2 py-2" href="{{ route('peran.create') }}">
    Tambah Data Peran
</a>



    <table id="example" class="table table-bordered border-dark table-hover">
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
                <th>Aksi</th>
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
                    <td>
                        <div class="d-flex gap-2">

                        <a href="{{ route('peran.show', $peran->id) }}"
                            class="btn btn-info btn-sm">
                             Detail
                        </a>

                        <a href="{{ route('peran.edit', $peran->id) }}"
                            class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('peran.destroy', $peran->id) }}"
                            method="post" class="d-inline">
                    
                 @csrf
                 @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">Delete
                 </button>
    </form>
 </div>
</td>
                </tr>

            @endforeach
        </tbody>
    </table>

</x-app>