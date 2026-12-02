@extends('pembicara.layout')

@section('judul', 'Data Pembicara')

@section('isi')
<h1>Data Pembicara</h1>

<p><a class="tombol" href="{{ route('pembicara.create') }}">Tambah Pembicara</a></p>

<table>
    <tr>
        <th>No</th>
        <th>Nama Pembicara</th>
        <th>Bidang Keahlian</th>
        <th>Portofolio</th>
        <th>Aksi</th>
    </tr>
    @forelse ($semua as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->keahlian }}</td>
        <td>
            @if ($row->portofolio)
                <a href="{{ $row->portofolio }}" target="_blank">Lihat portofolio</a>
            @else
                -
            @endif
        </td>
        <td>
            <a href="{{ route('pembicara.show', $row->id) }}">Detail</a> |
            <a href="{{ route('pembicara.edit', $row->id) }}">Edit</a>
        </td>
    </tr>
    @empty
    <tr><td colspan="5">Belum ada data pembicara.</td></tr>
    @endforelse
</table>
@endsection
