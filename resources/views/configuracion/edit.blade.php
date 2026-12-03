@extends('adminlte::page')

@section('title', 'Configuración del Sistema')

@section('content_header')
    <h1>Configuración del Sistema</h1>
@stop

@section('content')
    <div class="card card-primary card-outline">
        <div class="card-header p-2">
            <ul class="nav nav-pills">
                <li class="nav-item"><a class="nav-link active" href="#tab-general" data-toggle="tab"><i class="fas fa-info-circle"></i> General</a></li>
                <li class="nav-item"><a class="nav-link" href="#tab-logos" data-toggle="tab"><i class="fas fa-image"></i> Logos e Íconos</a></li>
                <li class="nav-item"><a class="nav-link" href="#tab-colores" data-toggle="tab"><i class="fas fa-palette"></i> Colores</a></li>
            </ul>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('configuracions.update', $configuracion->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="tab-content">
                    <!-- PESTAÑA 1: GENERAL -->
                    <div class="active tab-pane" id="tab-general">
                        <div class="form-group">
                            <label for="institucion">Nombre de la Institución</label>
                            <input type="text" name="institucion" class="form-control" value="{{ old('institucion', $configuracion->institucion) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $configuracion->descripcion) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="objetivos">Objetivos</label>
                            <textarea name="objetivos" class="form-control" rows="4">{{ old('objetivos', $configuracion->objetivos) }}</textarea>
                        </div>
                    </div>

                    <!-- PESTAÑA 2: LOGOS -->
                    <div class="tab-pane" id="tab-logos">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="icono">Ícono (FontAwesome)</label>
                                    <input type="text" name="icono" class="form-control" value="{{ old('icono', $configuracion->icono) }}" placeholder="ej: fas fa-home">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> Si subes un nuevo logo, este reemplazará al anterior. Deja el campo vacío para mantener el actual.
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            @foreach(['logo_principal' => 'Logo Principal', 'logo_secundario' => 'Logo Secundario', 'logo_terciario' => 'Logo Terciario'] as $key => $label)
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header bg-light">{{ $label }}</div>
                                        <div class="card-body text-center">
                                            @if($configuracion->$key)
                                                <img src="{{ asset('storage/' . $configuracion->$key) }}" alt="{{ $label }}" class="img-fluid mb-3" style="max-height: 100px;">
                                            @else
                                                <div class="text-muted mb-3">Sin imagen</div>
                                            @endif
                                            <div class="custom-file">
                                                <input type="file" name="{{ $key }}" class="custom-file-input" id="{{ $key }}">
                                                <label class="custom-file-label" for="{{ $key }}">Elegir archivo</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- PESTAÑA 3: COLORES -->
                    <div class="tab-pane" id="tab-colores">
                        <p class="text-muted">Selecciona los colores institucionales. Estos colores se usarán para generar los gráficos y la interfaz del sistema.</p>
                        <div class="row">
                            @for ($i = 1; $i <= 10; $i++)
                                <div class="col-md-3 col-sm-6">
                                    <div class="form-group">
                                        <label for="color_{{ $i }}">Color {{ $i }}</label>
                                        <div class="input-group">
                                            <input type="color" name="color_{{ $i }}" class="form-control" id="color_{{ $i }}" value="{{ old('color_'.$i, $configuracion->{'color_'.$i} ?? '#ffffff') }}">
                                            <input type="text" class="form-control" value="{{ $configuracion->{'color_'.$i} ?? '#ffffff' }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <hr>
                <div class="form-group text-right">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Guardar Configuración
                    </button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('js')
    <script>
        // Script para que el nombre del archivo se vea en el input file de AdminLTE
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
    </script>
@stop