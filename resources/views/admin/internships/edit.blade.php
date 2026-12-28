@extends('layouts.admin')

@section('title', 'Edit Lowongan Magang')
@section('heading', 'Edit Lowongan Magang')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.internships.update', $internship) }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.internships._form')
        </form>
    </div>
@endsection
