@extends('layouts.public')

@section('content')
<div class="container">
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-header">Categories</div>
<div class="card-body">
<h1 class="text-end">
<a href="{{ route('categories.create') }}" class="btn btn-info" role="button">
+ Add New
</a>
</h1>

<table class="table">
<thead>
<tr>
<th>#</th>
<th>Category</th>
<th></th>
</tr>
</thead>
<tbody>
@forelse($categories as $category)
<tr>
<td>{{ $category->id }}</td>
<td>{{ $category->category }}</td>
<td>
<div style="float:left; margin-left:5px;">
<a href="{{ route('categories.edit', $category) }}"
class="btn btn-success btn-sm">Edit</a>
</div>
</td>
</tr>
@empty
<tr>
<td colspan="3" class="text-center text-muted">No categories found.</td>
</tr>
@endforelse
</tbody>
</table>

</div>
</div>
</div><!-- .col-md-8 -->
</div>
</div>
@endsection

@section('scripts')
@endsection

@section('styles')
@endsection
