@extends('layouts.app')

@section('title', 'Raamatud')



@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Raamatud</h1>
    <form action="{{ route('books.index') }}" method="GET" class="d-flex" role="search">
        <input name="search" type="search" value="{{ request('search') }}" class="form-control me-2"
               placeholder="Otsi raamatuid..." minlength="3">
        <button class="btn btn-outline-primary" type="submit">Otsi</button>
    </form>

    <a href="{{ route('books.table') }}" class="btn btn-outline-primary">
        <i class="fa-solid fa-table me-1"></i> Tabelivaade
    </a>
</div>

    @if($books->count())
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
            @foreach($books as $book)
                <div class="col">
                    <div class="card h-100 shadow-sm position-relative">
                        <div class="card-body">
                            <h2 class="h6 card-title mb-1">{{ $book->title }}</h2>
                            <p class="card-text text-muted mb-0">
                                {{ $book->author?->name ?? 'Tundmatu autor' }}
                                @if($book->year)
                                    · {{ $book->year }}
                                @endif
                            </p>
                        </div>
                        <a href="{{ route('books.show', $book) }}" class="stretched-link"
                           aria-label="Vaata: {{ $book->title }}"></a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 text-end">
            {{ $books->links() }}
        </div>
    @else
        <p>Raamatuid ei leitud.</p>
    @endif
@endsection
