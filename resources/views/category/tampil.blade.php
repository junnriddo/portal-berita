@extends('layouts.master')
@section('content')
<div class="container paddding">
    <h1 class="text-primary my-3">Categories</h1>
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    @if(session('edit'))
    <div class="alert alert-warning">
        {{ session('edit') }}
    </div>
    @endif
    @if(session('hapus'))
    <div class="alert alert-danger">
        {{ session('hapus') }}
    </div>
    @endif
    <a href="{{route ('categories.create')}}" class="btn btn-primary btn-sm"><abbr title="tambah-data"><i class="fa fa-plus"></i></abbr></a>
    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th scope="col">Id</th>
                <th scope="col">Name</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $key => $item)
            <tr>
                <th scope="row">{{$key + 1}}</th>
                <td>{{$item->name}}</td>
                <td>
                    <form action="/categories/{{$item->id}}" method="post">
                    <a href="/categories/{{$item->id}}/edit" class="btn btn-warning btn-sm"><abbr title="edit-data"><i class="fa fa-pencil-square"></i></abbr></a>
                        @method('delete')
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm"><abbr title="hapus-data"><i class="fa fa-trash"></i></abbr></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3">Tidak ada Data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection