@extends('layouts.admin')

@section('title', 'Tambah Lowongan Magang')
@section('heading', 'Tambah Lowongan Magang')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.internships.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.internships._form')
        </form>
    </div>
@endsection
