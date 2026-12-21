@extends('admin.layout')
@section('title', __('admin.nav.profile'))

@section('content')
<form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="row g-3" data-unsaved>
  @csrf @method('PUT')
  <div class="col-lg-8">
    <div class="card shadow-sm border-0">
      <div class="card-body row g-3">
        @foreach ([['name', 'text'], ['username', 'text'], ['email', 'email']] as [$f, $t])
          <div class="col-md-{{ $f === 'name' ? 12 : 6 }}">
            @include('admin.partials.field', ['field' => ['name' => $f, 'type' => $t, 'required' => true, 'dir' => $f === 'name' ? null : 'ltr'], 'value' => $user->$f, 'label' => __('admin.f.'.$f)])
          </div>
        @endforeach
        <div class="col-12"><hr class="my-1"></div>
        <div class="col-md-4">
          @include('admin.partials.field', ['field' => ['name' => 'current_password', 'type' => 'password'], 'value' => null, 'label' => __('admin.f.current_password')])
        </div>
        <div class="col-md-4">
          @include('admin.partials.field', ['field' => ['name' => 'password', 'type' => 'password', 'help' => __('admin.help.password_keep')], 'value' => null, 'label' => __('admin.f.new_password')])
        </div>
        <div class="col-md-4">
          @include('admin.partials.field', ['field' => ['name' => 'password_confirmation', 'type' => 'password'], 'value' => null, 'label' => __('admin.f.password_confirmation')])
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        @include('admin.partials.field', ['field' => ['name' => 'avatar', 'type' => 'image'], 'value' => $user->avatar, 'label' => __('admin.f.avatar')])
        <dl class="small mt-3 mb-0 info-list">
          <dt class="text-muted fw-normal">{{ __('admin.f.role') }}</dt><dd>{{ __('admin.roles.'.$user->role) }}</dd>
          <dt class="text-muted fw-normal">{{ __('admin.f.last_login_at') }}</dt><dd>{{ $user->last_login_at?->format('Y-m-d H:i') ?? '—' }}</dd>
        </dl>
      </div>
      <div class="card-footer bg-white d-grid"><button class="btn btn-success"><i class="bi bi-check2"></i> {{ __('admin.save') }}</button></div>
    </div>
  </div>
</form>
@endsection
