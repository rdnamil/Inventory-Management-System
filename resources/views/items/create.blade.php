@extends('layouts.public')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Create an Item</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">

                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <label for="category_id">Category ID</label>
                                <input type="number" class="form-control" name="category_id" title="category_id" value="{{ old('category_id', null) }}" >
                                @error('category_id')
                                <p class="text-danger small fst-italic mt-1">{{$message}}</p>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" name="title" title="title" value="{{ old('title', null) }}" >
                                @error('title')
                                <p class="text-danger small fst-italic mt-1">{{$message}}</p>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="description">Description</label>
                                <input type="text" class="form-control" name="description" title="description" value="{{ old('description', null) }}" >
                                @error('description')
                                <p class="text-danger small fst-italic mt-1">{{$message}}</p>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="price">Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" class="form-control" name="price" title="price" value="{{ old('price', null) }}" >
                                </div>
                                @error('price')
                                <p class="text-danger small fst-italic mt-1">{{$message}}</p>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="quantity">Quantity</label>
                                <input type="number" class="form-control"
                                name="quantity" title="quantity" value="{{ old('quantity', null) }}" >
                                @error('quantity')
                                <p class="text-danger small fst-italic mt-1">{{$message}}</p>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="sku">SKU</label>
                                <input type="text" class="form-control" name="sku" title="sku" value="{{ old('sku', null) }}" >
                                @error('sku')
                                <p class="text-danger small fst-italic mt-1">{{$message}}</p>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="picture">Picture</label>
                                <input type="file" class="form-control" name="picture" title="picture" value="{{ old('picture', null) }}" >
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
                                <input type="submit" value="Add Item" class="btn btn-lg btn-primary w-100" style="margin-top:20px" />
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
