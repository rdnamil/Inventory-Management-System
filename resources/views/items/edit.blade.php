@extends('layouts.public')

@section('content')
<div class="container">
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-header">Edit an Item</div>
<div class="card-body">
<form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data">

@csrf
@method('PUT')
<div class="row">
<div class="col-md-12">
<label for="category_id">Category ID</label>
<input type="number" class="form-control" name="category_id" title="category_id" value="{{ old('category_id', $item->category_id) }}" >
@error('category_id')
<p class="text-danger small fst-italic mt-1">{{$message}}</p>
@enderror
</div>

<div class="col-md-12">
<label for="title">Title</label>
<input type="text" class="form-control" name="title" title="title" value="{{ old('title', $item->title) }}" >
@error('title')
<p class="text-danger small fst-italic mt-1">{{$message}}</p>
@enderror
</div>

<div class="col-md-12">
<label for="description">Description</label>
<input type="text" class="form-control" name="description" title="description" value="{{ old('description', $item->description) }}" >
@error('description')
<p class="text-danger small fst-italic mt-1">{{$message}}</p>
@enderror
</div>

<div class="col-md-12">
<label for="price">Price</label>
<div class="input-group">
<span class="input-group-text">$</span>
<input type="number" step="0.01" class="form-control" name="price" title="price" value="{{ old('price', $item->price) }}" >
</div>
@error('price')
<p class="text-danger small fst-italic mt-1">{{$message}}</p>
@enderror
</div>

<div class="col-md-12">
<label for="quantity">Quantity</label>
<input type="number" class="form-control"
name="quantity" title="quantity" value="{{ old('quantity', $item->quantity) }}" >
@error('quantity')
<p class="text-danger small fst-italic mt-1">{{$message}}</p>
@enderror
</div>

<div class="col-md-12">
<label for="sku">SKU</label>
<input type="text" class="form-control" name="sku" title="sku" value="{{ old('sku', $item->sku) }}" >
@error('sku')
<p class="text-danger small fst-italic mt-1">{{$message}}</p>
@enderror
</div>

<div class="col-md-12">
<label for="picture">Picture</label>
@if($item->picture)
<div class="mb-2">
<img src="{{ asset('storage/'.$item->thumbnailPath()) }}" alt="{{ $item->title }}" width="100" height="100" class="img-thumbnail">
</div>
@endif
<input type="file" class="form-control" name="picture" title="picture" accept="image/*" >
<div class="form-text">Optional. Leave empty to keep the current picture.</div>
@error('picture')
<p class="text-danger small fst-italic mt-1">{{$message}}</p>
@enderror
</div>
</div>
<div class="row">
<div class="col-md-6">
<a href="{{ route('items.index') }}" class="btn btn-lg btn-danger w-100" style="margin-top:20px">Cancel</a>
</div>
<div class="col-md-6">
<input type="submit" value="Save Item" class="btn btn-lg btn-success w-100" style="margin-top:20px" />
</div>
</div>
</form>
</div>
</div>
</div><!-- .col-md-8 -->
</div>
</div>
@endsection

@section('styles')
@endsection

@section('scripts')
@endsection
