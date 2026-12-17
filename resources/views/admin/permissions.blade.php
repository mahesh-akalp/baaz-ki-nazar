@extends('admin.layouts.app')

@section('title', 'Role permissions')

@section('content')
    <header class="admin-top"><h1>Role permissions</h1></header>
    <form method="post" action="{{ route('admin.permissions.update') }}">
        @csrf @method('PUT')
        @foreach($roles as $role)
            <section class="panel data-table-wrap">
                <h2>{{ $role->name }}</h2>
                <div class="form-grid">
                    @foreach($permissions as $permission)
                        <label class="field check"><input type="checkbox" name="permissions[{{ $role->id }}][]" value="{{ $permission->id }}" @checked($role->permissions->contains('id', $permission->id))><span>{{ $permission->name }}</span></label>
                    @endforeach
                </div>
            </section>
        @endforeach
        <button class="admin-button">Save permissions</button>
    </form>
@endsection