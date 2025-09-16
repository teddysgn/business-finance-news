<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <?php
    $master['settings'] = cache()->remember('admin_settings', 60 * 24, function () {
        return \App\Models\SysOption::all()->pluck('option_value', 'option_name')->toArray();
    });
    ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Admin Panel</title>
    @yield('meta')
    <!-- Fonts -->
    <link rel="shortcut icon" type="image/png" href="{{ route('uploads', $master['settings']['site_favicon'] ?? '') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css?family=Material+Icons+Outlined" rel="stylesheet">
    @yield('css')
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    {{-- <script src="{{ mix('js/manifest.js') }}"></script>
    <script src="{{ mix('js/vendor.js') }}"></script>
    <script src="{{ mix('js/app.js') }}"></script>
    <script src="{{ mix('js/loading.js') }}"></script>
    <script src="{{ mix('js/select2.min.js') }}"></script> --}}

    <!-- TinyMCE Latest Free Version -->
    <script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <link rel="stylesheet" href="{{ mix('css/styles.css') }}">

    <script type="module">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#64748b',
                        accent: '#f59e0b',
                        success: '#10b981',
                        warning: '#f59e0b',
                        error: '#ef4444',
                        dark: '#1e293b',
                        light: '#f8fafc'
                    }
                }
            }
        }
        // Initialize Select2 after jQuery is loaded
        $(document).ready(function() {
            $('select').select2();
        });
    </script>
    <style>
        .select2-container .select2-selection--single {
            height: 40px;
            line-height: 40px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans overflow-x-hidden ">
    <!-- Sidebar -->
    @include('Admin::components.sidebar')

    <!-- Main Content Area -->
    <div class="main-content min-h-screen lg:ml-64">
        @yield('content')
    </div>

    <!-- Footer -->
    @include('Admin::components.footer')

    @stack('js')
    @yield('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuBtn = document.getElementById('userMenuBtn');
            const dropdown = document.getElementById('userDropdown');

            // Toggle khi click nút
            menuBtn.addEventListener('click', function(e) {
                e.stopPropagation(); // Không truyền sự kiện lên trên
                console.log(123);

                dropdown.classList.toggle('hidden');
            });

            // Ẩn menu khi click ra ngoài
            document.addEventListener('click', function(e) {
                if (!dropdown.classList.contains('hidden')) {
                    dropdown.classList.add('hidden');
                }
            });

            // Ngăn click bên trong dropdown đóng menu
            dropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    </script>
    <script type="module">
        $(function() {
            // State
            var isSidebarCollapsed = false;
            var $window = $(window);

            // Sidebar toggle logic (refactored)
            function isMobile() {
                return $(window).width() < 1024;
            }

            function setSidebarState(collapsed) {
                if (isMobile()) {
                    // $('#sidebar').removeClass('sidebar-collapsed').css('transform', 'translateX(0)');
                    $('.main-content').css('margin-left', '0');
                    $('#toggleSidebarDesktop').removeClass('active');
                    $('#desktopToggleIcon').attr('class', 'fas fa-bars text-lg');
                } else {
                    if (collapsed) {
                        $('#sidebar').css('transform', 'translateX(-100%)').removeClass('sidebar-collapsed');
                        $('.main-content').css('margin-left', '0');
                        $('#toggleSidebarDesktop').addClass('active');
                        $('#desktopToggleIcon').attr('class', 'fas fa-chevron-right text-lg');
                    } else {
                        $('#sidebar').css('transform', 'translateX(0)').removeClass('sidebar-collapsed');
                        $('.main-content').css('margin-left', '256px');
                        $('#toggleSidebarDesktop').removeClass('active');
                        $('#desktopToggleIcon').attr('class', 'fas fa-bars text-lg');
                    }
                }
            }

            function openMobileSidebar() {
                $('#sidebar').removeClass('-translate-x-full');
                $('#mobileOverlay').removeClass('hidden');
                $('body').css('overflow', 'hidden');
            }

            function closeMobileSidebar() {
                $('#sidebar').addClass('-translate-x-full');
                $('#mobileOverlay').addClass('hidden');
                $('body').css('overflow', '');
            }

            function toggleDesktopSidebar() {
                var collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                collapsed = !collapsed;
                localStorage.setItem('sidebarCollapsed', collapsed);
                setSidebarState(collapsed);
                $('#toggleSidebarDesktop').css('transform', 'scale(0.95)');
                setTimeout(function() {
                    $('#toggleSidebarDesktop').css('transform', '');
                }, 150);
            }

            // Event bindings (refactored)
            $('#toggleSidebarDesktop').off('click').on('click', function() {
                if (!isMobile()) toggleDesktopSidebar();
            });
            $('#toggleSidebarMobile').off('click').on('click', function() {
                if (isMobile()) openMobileSidebar();
            });
            $('#closeSidebar, #mobileOverlay').off('click').on('click', function() {
                if (isMobile()) closeMobileSidebar();
            });

            $(window).on('resize', function() {
                clearTimeout(this._to);
                this._to = setTimeout(function() {
                    if (isMobile()) closeMobileSidebar();
                    else {
                        $('#sidebar').removeClass('-translate-x-full');
                        $('#mobileOverlay').addClass('hidden');
                        $('body').css('overflow', '');
                    }
                    setSidebarState(localStorage.getItem('sidebarCollapsed') === 'true');
                }, 100);
            });

            // Comment out global keydown handler
            /*
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    $('[id$="Dropdown"]').addClass('hidden');
                    if (isMobile() && !$('#sidebar').hasClass('-translate-x-full')) {
                        closeMobileSidebar();
                    }
                }
            });
            */

            // Init sidebar state on load
            $(window).on('load', function() {
                var collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                setSidebarState(collapsed);
                if (isMobile()) closeMobileSidebar();
            });

            // Tooltip (title attr)
            // $navItems.each(function() {
            //     var t = $(this).find('.nav-text').text();
            //     if (t) $(this).attr('title', t);
            // });

            // DropdownManager + ripple effect và animation CSS
            // class DropdownManager {
            //     constructor() {
            //         this.$all = $('.dropdown');
            //         this.init();
            //     }
            //     init() {
            //         this.$all.each((_, el) => {
            //             var $d = $(el),
            //                 $tog = $d.find('.dropdown-toggle'),
            //                 $m = $d.find('.dropdown-menu');
            //             $tog.on('click', e => {
            //                 // Only prevent default if clicking on dropdown toggle
            //                 if ($(e.target).closest('.dropdown-toggle').length) {
            //                     e.preventDefault();
            //                     e.stopPropagation();
            //                 }
            //                 this.toggle($d);
            //             });
            //             $m.on('click', e => e.stopPropagation());
            //         });
            //         $(document).on('click', () => this.closeAll());
            //         // Comment out dropdown escape key handler
            //         /*
            //         $(document).on('keydown', e => e.key === 'Escape' && this.closeAll());
            //         */
            //     }
            //     toggle($d) {
            //         var active = $d.hasClass('active');
            //         this.closeAll();
            //         if (!active) {
            //             $d.addClass('active');
            //             setTimeout(() => $d.find('.dropdown-item').first().focus(), 100);
            //         }
            //     }
            //     closeAll() {
            //         this.$all.removeClass('active');
            //     }
            // }
            // new DropdownManager();

            // ripple
            $('.nav-item, .dropdown-item').on('click', function(e) {
                var $el = $(this),
                    pos = $el.offset(),
                    size = Math.max($el.outerWidth(), $el.outerHeight());
                var $rip = $('<span/>').css({
                    position: 'absolute',
                    width: size,
                    height: size,
                    left: e.pageX - pos.left - size / 2,
                    top: e.pageY - pos.top - size / 2,
                    background: 'rgba(59,130,246,0.3)',
                    borderRadius: '50%',
                    transform: 'scale(0)',
                    animation: 'ripple 0.6s ease-out',
                    pointerEvents: 'none'
                });
                $el.css({
                    position: 'relative',
                    overflow: 'hidden'
                }).append($rip);
                setTimeout(() => $rip.remove(), 600);
            });

            // thêm CSS ripple
            $('<style>@keyframes ripple{to{transform:scale(2);opacity:0;}}</style>').appendTo('head');
        });
    </script>
</body>

</html>
