@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('heading', 'Edit Berita')

@section('content')
    <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl">
        <form method="POST" action="{{ route('admin.news.update', $article) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.news._form')
        </form>
    </div>
@endsection
