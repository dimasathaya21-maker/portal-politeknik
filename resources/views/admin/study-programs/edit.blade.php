@extends('layouts.admin')

@section('title', 'Edit Program Studi')
@section('heading', 'Edit Program Studi')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.study-programs.update', $studyProgram) }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.study-programs._form')
        </form>
    </div>
@endsection
