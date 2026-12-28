@extends('layouts.admin')

@section('title', 'Edit Pengumuman')
@section('heading', 'Edit Pengumuman')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.announcements._form')
        </form>
    </div>
@endsection
