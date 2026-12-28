@extends('layouts.admin')

@section('title', 'Tambah Mitra Industri')
@section('heading', 'Tambah Mitra Industri')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.partners.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.partners._form')
        </form>
    </div>
@endsection
