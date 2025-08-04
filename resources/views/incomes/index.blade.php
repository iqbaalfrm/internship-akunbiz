@extends('layouts.app')

@section('content')
<h2>Daftar Pemasukan</h2>
<a href="{{ route('incomes.create') }}">Tambah Pemasukan</a>

<table>
    <thead>
        <tr><th>Judul</th><th>Jumlah</th><th>Tanggal</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach ($incomes as $income)
        <tr>
            <td>{{ $income->title }}</td>
            <td>Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
            <td>{{ $income->created_at->format('d M Y') }}</td>
            <td>
                <a href="{{ route('incomes.edit', $income->id) }}">Edit</a> |
                <form action="{{ route('incomes.destroy', $income->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
