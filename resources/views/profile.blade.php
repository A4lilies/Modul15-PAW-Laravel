@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>My Profile</h4>
    <hr>
    <div class="px-4 py-3 bg-light rounded-3 border">
        <div class="mb-3">
            <label class="form-label text-muted">Nama</label>
            <h5 class="mb-0">{{ Auth::user()->name }}</h5>
        </div>
        <div>
            <label class="form-label text-muted">Email</label>
            <h5 class="mb-0">{{ Auth::user()->email }}</h5>
        </div>
    </div>
</div>
@endsection
