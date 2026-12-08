@extends('layouts.public')

@section('content')
<div class="container">
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-header">Catagories</div>
<div class="card-body">
<h1 class="text-end">
<a href="{{ route('catagories.create') }}" class="btn btn-info" role="button">
+ Add New
</a>
</h1>

<table class="table">
<thead>
<tr>
<th>#</th>
<th>Catagory</th>
<th></th>
</tr>
</thead>
<tbody>
@forelse($catagories as $catagory)
<tr>
<td>{{ $catagory->id }}</td>
<td>{{ $catagory->catagory }}</td>
<td>
<div style="float:left; margin-left:5px;">
<a href="{{ route('catagories.edit', $catagory) }}"
class="btn btn-success btn-sm">Edit</a>
</div>
</td>
</tr>
@empty
<tr>
<td colspan="3" class="text-center text-muted">No catagories found.</td>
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
