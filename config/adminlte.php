<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    */

    'title' => config('adminlte.title', 'IME'),
    'title_prefix' => 'IME | ',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    */

    'logo' => 'IME',
    // Obtiene el valor de 'logo_img' desde la configuración de la base de datos, si no está disponible, usa el valor por defecto
    'logo_img' => config('adminlte.logo_img'),
    'logo_img_class' => 'brand-image elevatrion-3',
    // Obtiene el valor de 'logo_img_xl' desde la configuración de la base de datos, si no está disponible, usa el valor por defecto
    'logo_img_xl' => config('adminlte.logo_img_xl'),
    'logo_img_xl_class' => '',
    'logo_img_alt' => 'IME',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    */

    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'Auth Logo',
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    */

    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'assets/img/logo_ime.png',
            'alt' => 'IME',
            'effect' => 'animation__shake',
            'width' => 200,
            'height' => 200,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    */

    'usermenu_enabled' => true,
    'usermenu_header' => true,
    'usermenu_header_class' => 'bg-white',
    'usermenu_image' => true,
    'usermenu_desc' => true,
    'usermenu_profile_url' => false,
    'usermenu' => [
        'container' => 'ul',
        'menu' => [
            [
                'text' => 'Mi Perfil',
                'url'  => 'perfil',
                'icon' => 'fas fa-fw fa-user',
            ],
            [
                'header' => 'Acciones',
            ],
            [
                'text' => 'Cerrar Sesión',
                'url'  => 'logout',
                'method' => 'post',
                'icon' => 'fas fa-fw fa-sign-out-alt',
                'classes' => 'text-danger',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    */

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    */

    'classes_body' => '',
    'classes_brand' => 'justify-content-center',
    'classes_brand_text' => 'd-none',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    */

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    */

    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,
    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Asset Bundling
    |--------------------------------------------------------------------------
    */

    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    */

    'menu' => [
        // Navbar items:
        [
            'type' => 'navbar-search',
            'text' => 'search',
            'topnav_right' => true,
        ],
        // Sidebar items:
        [
            'text' => 'Inicio',
            'url'  => 'home',
            'icon' => 'fas fa-fw fa-home',
        ],
        [
            'text'  => 'Crear Encuestas',
            'icon'  => 'fas fa-fw fa-file',
            'route' => 'encuesta.index',
        ],
        [
            'text'  => 'Asignar Accesos',
            'icon'  => 'fas fa-fw fa-key',
            'route' => 'encuestas.accesos.index',
        ],
        [
            'text'  => 'Responder Encuestas',
            'icon'  => 'fas fa-fw fa-file',
            'route' => 'responder.index',
        ],
        [
            'text'  => 'Indice Multidimensional',
            'icon'  => 'fas fa-fw fa-star',
            'route' => 'indice.index',
        ],
        [
            'text'  => 'Medios de Verificacion',
            'icon'  => 'fas fa-fw fa-file',
            'route' => 'medios-verificacion.index',
        ],
        [
            'text'  => 'Terminos de Verificacion',
            'icon'  => 'fas fa-fw fa-file',
            'route' => 'terminos-verificacion.index',
        ],
        [
            'text' => 'Administracion',
            'icon' => 'fas fa-cog',
            'submenu' => [
                [
                    'text' => ' Configuracion de la Institucion',
                    'shift' => 'ml-3',
                    'route' => 'configuracions.index',
                ],
                [
                    'text' => 'Lineas Programaticas',
                    'shift' => 'ml-3',
                    'route' => 'linea.index',
                ],
                [
                    'text' => 'Dimensiones',
                    'shift' => 'ml-3',
                    'route' => 'dimension.index',
                ],
                [
                    'text' => 'Subdimensiones',
                    'shift' => 'ml-3',
                    'route' => 'subdimension.index',
                ],
            ],
        ],
        [
            'text' => 'Usuarios y Permisos',
            'icon' => 'fas fa-users',
            'submenu' => [
                [
                    'text' => 'Usuarios',
                    'shift' => 'ml-3',
                    'icon' => 'fas fa-users',
                    'route' => 'usuarios.index',
                ],
                [
                    'text' => 'Roles',
                    'shift' => 'ml-3',
                    'icon' => 'fas fa-user-tag',
                    'route' => 'role.index',
                ],
                [
                    'text' => 'Permisos',
                    'shift' => 'ml-3',
                    'icon' => 'fas fa-hand-sparkles',
                    'route' => 'permiso.index',
                ],
            ],
        ],
        [
            'text' => 'Ayuda en Linea',
            'icon' => 'fas fa-info-circle',
            'submenu' => [
                [
                    'text' => 'Manual de Usuario',
                    'shift' => 'ml-3',
                    'icon' => 'fas fa-book',
                    'url'  => 'https://ime.facso.cl/manual_usuario_ime.pdf',
                ],
                [
                    'text' => 'Acerca de IME',
                    'shift' => 'ml-3',
                    'icon' => 'fas fa-info',
                    'url'  => 'https://ime.facso.cl/acerca-de-ime/',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    */

    'plugins' => [
        'Datatables' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/chart.js',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8',
                ],
            ],
        ],
        'Pace' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
        'Summernote' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.js',
                ],
            ],
        ],
        'CsrfSetup' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => 'js/csrf-setup.js',
                ],
            ],
        ],
        'CustomAvatar' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => 'data:text/css;base64,LnVzZXItaW1hZ2UsIC51c2VyLW1lbnUgaW1nLCAubmF2YmFyLW5hdiAudXNlci1tZW51ID4gYSA+IGltZyB7IGJvcmRlcjogbm9uZSAhaW1wb3J0YW50OyBib3gtc2hhZG93OiBub25lICFpbXBvcnRhbnQ7IHBhZGRpbmc6IDA7IH0=',
                ],
            ],
        ],
        'CustomStyles' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => true, 
                    'location' => 'assets/css/styles.css', 
                ],
            ],
        ],
        'DynamicColors' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => 'data:text/css;base64,' . base64_encode('
                        :root {
                            /* 1. Tus variables personalizadas (por si las usas en gráficos) */
                            --color-1: ' . (config('adminlte.color_1') ?? '#007bff') . ';
                            --color-2: ' . (config('adminlte.color_2') ?? '#6c757d') . ';
                            --color-3: ' . (config('adminlte.color_3') ?? '#28a745') . ';
                            --color-4: ' . (config('adminlte.color_4') ?? '#dc3545') . ';
                            --color-5: ' . (config('adminlte.color_5') ?? '#ffc107') . ';

                            /* 2. Sobreescribimos los colores base de Bootstrap y AdminLTE */
                            --bs-primary: ' . (config('adminlte.color_1') ?? '#007bff') . ';
                            --bs-secondary: ' . (config('adminlte.color_2') ?? '#6c757d') . ';
                            --bs-success: ' . (config('adminlte.color_3') ?? '#28a745') . ';
                            --bs-danger: ' . (config('adminlte.color_4') ?? '#dc3545') . ';
                            --bs-warning: ' . (config('adminlte.color_5') ?? '#ffc107') . ';
                            
                            /* AdminLTE usa su propia variable para el menú */
                            --primary: ' . (config('adminlte.color_1') ?? '#007bff') . '; 
                        }
                    '),
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    */

    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    */

    'livewire' => false,
];