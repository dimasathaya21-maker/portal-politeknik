@extends('layouts.admin')

@section('title', 'Edit Mitra Industri')
@section('heading', 'Edit Mitra Industri')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.partners.update', $partner) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.partners._form')
        </form>
    </div>
@endsection
