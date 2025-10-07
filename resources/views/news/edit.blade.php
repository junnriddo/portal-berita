@extends('layouts.master')

@section('content')
<div class="container paddding">
    <h1 class="text-primary my-2">Update News</h1>

    <form action="/news/{{ $news->id }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')

        {{-- Title --}}
        <div class="form-group">
            <label for="title">Title</label>
            <input
                type="text"
                class="form-control"
                id="title"
                name="title"
                value="{{ $news->title }}">
            @error('title')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        {{-- Content --}}
        <div class="form-group mt-3">
            <label for="content">Content</label>
            <textarea
                name="content"
                id="content"
                class="form-control"
                cols="30"
                rows="10">{{ $news->content }}</textarea>
            @error('content')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        {{-- Category --}}
        <div class="form-group mt-3">
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" class="form-control">
                <option value="">Select a Category</option>
                @forelse ($categories as $item)
                    <option value="{{ $item->id }}"
                        {{ $item->id === $news->category_id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @empty
                    <option value="">No Categories</option>
                @endforelse
            </select>
            @error('category_id')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        {{-- Thumbnail --}}
        <div class="form-group mt-3">
            <label for="thumbnail">Thumbnail</label>
            <input
                type="file"
                class="form-control"
                id="thumbnail"
                name="thumbnail">
            @error('thumbnail')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-primary mt-4">
            Update
        </button>
    </form>
</div>
@endsection