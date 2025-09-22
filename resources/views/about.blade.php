@extends('layouts.master')
@section('title', 'About Page')

@section('content')

<h1 class="text-2xl">Handoko</h1>

<table  class="table-auto bg-blue-300 border-black p-4S">
    <thead class="bg-blue-500 p-2">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $user)
        <tr>
            <td><?= $loop->iteration ?></td>
            <td>{{ $user -> name }}</td>
            <td>{{ $user -> email }}</td>
        </tr>
        
        @empty
            <tr>
        <td colspan="3">Data tidak ada</td>
    </tr>
        @endforelse
    </tbody>
</table>
@endsection