@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Raamatud (tabel)</h1>
        <form action="{{ route('books.index') }}" method="GET" class="d-flex" role="search">
        <input name="search" type="search" value="{{ request('search') }}" class="form-control me-2"
               placeholder="Otsi raamatuid..." minlength="3">
        <button class="btn btn-outline-primary" type="submit">Otsi</button>
    </form>
        <a href="{{ route('books.index') }}" class="btn btn-outline-primary">
            <i class="fa-solid fa-table-cells-large me-1"></i> Kaardivaade
        </a>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>
                    <a href="{{ route('books.table', ['sort' => 'title', 'direction' => request('sort') === 'title' && request('direction') === 'asc' ? 'desc' : 'asc']) }}">
                        Pealkiri
                    </a>
                </th>
                <th>
                    <a href="{{ route('books.table', ['sort' => 'author', 'direction' => request('sort') === 'author' && request('direction') === 'asc' ? 'desc' : 'asc']) }}">
                        Autor
                    </a>
                </th>
                <th>Ilmumisaasta</th>
                <th>ISBN</th>
                <th>Leheküljed</th>
                <th>Loodud</th>
                <th>Uuendatud</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author->name ?? '-' }}</td>
                    <td>{{ $book->published_year ?? '-' }}</td>
                    <td>
                        @if($book->isbn)
                            {{ $book->isbn }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $book->pages ?? '-' }}</td>
                    <td>{{ $book->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $book->updated_at->format('d.m.Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Raamatuid ei leitud.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $books->appends(request()->query())->links() }}
</div>
@endsection
