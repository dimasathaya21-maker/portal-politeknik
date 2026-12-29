@extends('layouts.admin')

@section('title', 'Edit Edisi')
@section('heading', 'Edit Edisi Terbit')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.issues.update', $issue) }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.issues._form')
        </form>
    </div>
@endsection
