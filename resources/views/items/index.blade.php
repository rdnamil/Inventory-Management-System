@extends('layouts.public')

@section('content')
<div class="container">
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-header">Products</div>
<div class="card-body">
<h1 class="text-end">
<a href="{{ route('items.create') }}" class="btn btn-info" role="button">
+ Add New
</a>
</h1>

<table class="table">
<thead>
<tr>
<th>#</th>
<th>Product</th>
<th></th>
</tr>
</thead>
<tbody>
@forelse($items as $item)
<tr>
<td>{{ $item->id }}</td>
<td>{{ $item->title }}</td>
<td>
<div style="float:left; margin-left:5px;">
<a href="{{ route('items.edit', $item) }}"
class="btn btn-success btn-sm">Edit</a>
</div>
<div style="float:left; margin-left:5px;">
<form method="post" action="{{ route('items.destroy', $item) }}"
onsubmit="return confirm('Delete product? Are you sure?')">
@csrf
@method('DELETE')
<input type="submit" name="submit" value="Delete"
class="btn btn-sm btn-danger"/>
</form>
</div>
</td>
</tr>
@empty
<tr>
<td colspan="3" class="text-center text-muted">No products found.</td>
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
