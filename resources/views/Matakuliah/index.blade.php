<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body{
            background:#f4f6f9;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
        }

        .table th{
            background:#0d6efd;
            color:white;
            text-align:center;
            vertical-align:middle;
        }

        .table td{
            vertical-align:middle;
        }

        .btn{
            border-radius:8px;
        }

        h2{
            font-weight:bold;
        }
    </style>

</head>
<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>
                    <i class="fa-solid fa-book"></i>
                    Data Mata Kuliah
                </h2>

                <a href="{{ route('mata_kuliah.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Create
                </a>

            </div>

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jurusan</th>
                        <th>Kode Mata Kuliah</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @foreach ($mata_kuliah as $m)

                    <tr>

                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $m->Jurusan }}</td>
                        <td>{{ $m->KodeMK }}</td>
                        <td>{{ $m->NamaMK }}</td>
                        <td>{{ $m->SKS }}</td>

                        <td>

                            <a href="{{ route('mata_kuliah.edit', $m->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="fa-solid fa-pen"></i>

                            </a>

                            <form action="{{ route('matakuliah.destroy', $m->id) }}"
                                  method="POST"
                                  style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">

                                    <i class="fa-solid fa-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>