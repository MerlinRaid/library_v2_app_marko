@extends('layouts.app')

@section('title', 'Impordi raamatud CSV failist')

@section('content')
<div class="container">
    <h1 class="mb-4">Raamatute import</h1>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.books.import') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="csv" class="form-label">Vali CSV fail</label>
            <input type="file" name="csv" id="csv" class="form-control" required>
            <div class="form-text">CSV peab olema UTF-8 kodeeringus, semikooloniga eraldatud.</div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-file-import me-1"></i> Impordi
        </button>
    </form>

    <div class="mt-4">
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Tagasi raamatute haldusesse
        </a>
    </div>
</div>
@endsection
