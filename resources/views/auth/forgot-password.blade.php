@extends('layouts/main')

@section('titulo','Recuperar Contraseña')

@section('contenido')
<section class="vh-100">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-4 text-black">
                <div class="d-flex align-items-center h-custom-2 px-5 ms-xl-4 mt-5 pt-5 pt-xl-0 mt-xl-n5">
                    <form action="{{ route('password.email') }}" method="post" style="width: 23rem;">
                        @csrf
                        <center>
                            <img src="{{ asset('assets/img/logo_ime.png') }}" height="150" class="mb-5 txt-center" />
                        </center>
                        <h3 class="fw-normal mb-3 pb-3 mt-2" style="letter-spacing: 1px;">Recuperar Contraseña</h3>
                        <p class="text-muted small mb-4">
                            Ingresa tu correo y te enviaremos un enlace para restablecer tu contraseña.
                        </p>

                        {{-- Mensaje de éxito --}}
                        @if (session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif

                        <div data-mdb-input-init class="form-outline mb-4">
                            <label class="form-label" for="email">Correo</label>
                            <input type="email" id="email" name="email"
                                   class="form-control form-control-md @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required autofocus />
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="pt-1 mb-4">
                            <button data-mdb-button-init data-mdb-ripple-init
                                    class="btn btn-info btn-lg btn-block w-100" type="submit">
                                Enviar enlace
                            </button>
                        </div>

                        <div class="text-center">
                            <a href="{{ route('login') }}" class="small">Volver al inicio de sesión</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-sm-8 px-0 d-none d-sm-block">
                <img src="{{ asset('assets/img/back_02.jpg') }}" alt="Recuperar contraseña"
                     class="w-100 vh-100" style="object-fit: cover; object-position: left;">
            </div>
        </div>
    </div>
</section>
@endsection