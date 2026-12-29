@extends('layouts.admin')

@section('title', 'Tambah Edisi')
@section('heading', 'Tambah Edisi Terbit')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.issues.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.issues._form')
        </form>
    </div>
@endsection
