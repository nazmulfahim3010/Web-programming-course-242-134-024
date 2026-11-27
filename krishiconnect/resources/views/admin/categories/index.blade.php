@extends('layouts.app')
@section('title', 'Categories')
@section('content')
<h3 class="mb-3">Product categories</h3>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5>Add category</h5>
                <form method="POST" action="{{ route('admin.categories.store') }}" data-once>
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <input id="description" name="description" value="{{ old('description') }}" class="form-control">
                    </div>
                    <button class="btn btn-primary" type="submit">Add</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="table-responsive">
            <table class="table table-kc table-hover align-middle bg-white">
                <thead><tr><th>Name</th><th>Slug</th><th class="text-center">Listings</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td colspan="1">
                            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="d-flex gap-2" id="cat-{{ $category->id }}">
                                @csrf @method('PUT')
                                <input name="name" value="{{ $category->name }}" class="form-control form-control-sm" required>
                                <input type="hidden" name="description" value="{{ $category->description }}">
                                <button class="btn btn-sm btn-outline-primary" type="submit">Rename</button>
                            </form>
                        </td>
                        <td class="text-muted small">{{ $category->slug }}</td>
                        <td class="text-center">{{ $category->listings_count }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete this category?" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit" @disabled($category->listings_count > 0) title="{{ $category->listings_count > 0 ? 'In use' : 'Delete' }}"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
