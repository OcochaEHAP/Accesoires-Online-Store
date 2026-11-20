@extends('layouts.admin')

@section('title', 'Create Product')

@section('content')
    @include('admin.products._form', ['mode' => 'create'])
@endsection
