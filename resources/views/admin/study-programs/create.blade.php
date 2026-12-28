@extends('layouts.admin')

@section('title', 'Tambah Program Studi')
@section('heading', 'Tambah Program Studi')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.study-programs.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.study-programs._form')
        </form>
    </div>
@endsection
