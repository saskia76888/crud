@extends('layouts.app')
@section('content')

@if(session('success'))
    <p class="alert alert-success">{{ session('success') }}</p>
@endif

<body id="page-top">
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800">Data Karyawan</h1>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Sisfo Pegawai</h6>
                        </div>
                        <div class="card-body">
                            <a class="btn btn-primary mb-3" href="{{ route('karyawan.create') }}">Tambah Data</a>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Foto Karyawan</th>
                                            <th>NIP</th>
                                            <th>Nama Karyawan</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Departemen</th>
                                            <th>Gaji Karyawan</th>
                                            <th>Alamat</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $no = 1; @endphp
                                        @foreach($karyawan as $item)
                                            <tr>
                                                <td>{{ $no++ }}</td>
                                                <td>
                                                    @if ($item->foto)
                                                        <img style="max-width:100px; max-height:100px" src="{{ url('foto/'.$item->foto) }}" alt="Foto Karyawan">
                                                    @endif
                                                </td>
                                                <td>{{ $item->nip }}</td>
                                                <td>{{ $item->nama_karyawan }}</td>
                                                <td>{{ $item->jenis_kelamin }}</td>
                                                <td>{{ $item->departemen->nama_departemen ?? '-' }}</td>
                                                <td>{{ $item->gaji_karyawan }}</td>
                                                <td>{{ $item->alamat }}</td>
                                                <td>
                                                    <a class="btn btn-sm btn-primary" href="{{ route('karyawan.edit', $item->id) }}">Edit</a>
                                                    <form action="{{ route('karyawan.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda Ingin Menghapus Data ?')">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div> <!-- container-fluid -->
            </div> <!-- content -->
        </div> <!-- content-wrapper -->
    </div> <!-- wrapper -->
</body>

@endsection
