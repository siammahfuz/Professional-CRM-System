<div class="mb-3"><label class="form-label">Role Name *</label><input name="name" class="form-control" value="{{ old('name',$role->name ?? '') }}" required></div>
<div class="mb-2 fw-semibold">Permissions</div>
<div class="row g-2">
@foreach($permissions as $p)
<div class="col-md-4 col-lg-3"><div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->name }}" id="perm-{{ $p->id }}" {{ (isset($role) && $role->permissions->contains('id',$p->id)) || in_array($p->name, old('permissions',[])) ? 'checked' : '' }}><label class="form-check-label" for="perm-{{ $p->id }}">{{ $p->name }}</label></div></div>
@endforeach
</div>