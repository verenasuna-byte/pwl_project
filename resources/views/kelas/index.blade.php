<!doctype html>
<html lang="en">
    <body>
        <table class="table table-striped">
            <thread>
            </thread>
            @foreach ($kelas qw $k)
            <tr>
                <td>{{$k->id}}</td>
                <td>{{$k->kode_kelas}}</td>
                <td>{{$k->dosen->Fullname}}</td>
                <td>{{$k->mataKuliah->Nama_Mata_Kuliah}}</td>
                <td>{{$k->ruang_kelas}}</td>
                <td>{{$k->hari}}</td>
                <td>{{$k->jam}}</td>
                <td>{{$k->tahun_ajaran}}</td>
                <td>
                    <form action="{{ action([App\
                </td>
            </tr>
        </table>
    </body>