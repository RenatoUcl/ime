@extends('adminlte::page')

@section('title','Bienvenido al IME')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card mt-3">
                <div class="card-header">
                    {{ __('Bienvenido al IME ') }} : {{ auth()->user()->nombre ?? 'Usuario' }} {{ auth()->user()->ap_paterno ?? 'Apellido 1' }}
                </div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
