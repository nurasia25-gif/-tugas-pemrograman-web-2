<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-primary my-2 py-2" href="{{ route('film.create') }}
">Tambah Data Film</a>

   <table id="example" class="table table-bordered border-dark table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>judul</th>
                <th>genre</th>
                <th>sutradara</th>
                <th>tahun_rilis</th>
                <th>durasi</th>
                <th>aksi</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($films as $film)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $film->judul }}</td>
                    <td>{{ $film->genre }}</td>
                    <td>{{ $film->sutradara }}</td>
                    <td>{{ $film->tahun_rilis }}</td>
                    <td>{{ $film->durasi }} menit</td>
                    <td>
                         <div class="d-flex gap-2">
                        <a class="btn btn-warning btn-sm"
                            href="{{ route('film.edit', $film->id) }}
                            ">edit</a>
                        <a class="btn btn-info btn-sm" href="{{ route('film.show', $film->id) }}">show</a>

                        <form method='post' class="d-inline" action="{{ route('film.destroy', $film->id) }}">
                            @csrf
                            @method('delete')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus data tersebut?')"
                                class="btn btn-sm btn-danger">delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>


</x-app>
