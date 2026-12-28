@extends('layouts.admin')

@section('title', 'Tambah Fasilitas')
@section('heading', 'Tambah Fasilitas')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.facilities._form')
        </form>
    </div>
@endsection
