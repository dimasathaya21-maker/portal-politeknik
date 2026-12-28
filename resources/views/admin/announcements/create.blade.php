@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')
@section('heading', 'Tambah Pengumuman')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.announcements.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.announcements._form')
        </form>
    </div>
@endsection
