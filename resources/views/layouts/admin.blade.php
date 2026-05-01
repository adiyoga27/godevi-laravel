@auth
@unless(auth()->user()->hasRole(['admin', 'villager']))
<script>window.location="{{ route('home') }}";</script>
@endunless
@endauth
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | GODEVI Admin</title>

    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.2/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ionicons@6.1.3/dist/css/ionicons.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.9.2/styles/overlayscrollbars.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Summernote -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.css">

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('home') }}" class="nav-link" target="_blank"><i class="fas fa-external-link-alt mr-1"></i> View Site</a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-user-circle mr-1"></i>
                    <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-item-text text-muted">
                        <strong>{{ auth()->user()->name }}</strong><br>
                        <small>{{ auth()->user()->email }}</small>
                    </span>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('home') }}" class="dropdown-item" target="_blank">
                        <i class="fas fa-globe mr-2"></i> View Site
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item"><i class="fas fa-sign-out-alt mr-2"></i> Logout</button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Main Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <i class="fas fa-map-marked-alt brand-image" style="font-size:1.6rem;color:#f59e0b"></i>
            <span class="brand-text font-weight-light">GO<span style="color:#f59e0b">DEVI</span></span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="info">
                    <a href="#" class="d-block">{{ auth()->user()->name }}</a>
                    <small class="text-muted">{{ auth()->user()->roles->first()->name ?? 'User' }}</small>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu">
                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard')?'active':'' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <!-- Events -->
                    <li class="nav-item {{ request()->routeIs('admin.events.*')?'menu-open':'' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.events.*')?'active':'' }}">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Events<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.events.index') }}" class="nav-link {{ request()->routeIs('admin.events.index')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>All Events</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.events.create') }}" class="nav-link {{ request()->routeIs('admin.events.create')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>Add Event</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Homestays -->
                    <li class="nav-item {{ request()->routeIs('admin.homestays.*')?'menu-open':'' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.homestays.*')?'active':'' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Homestays<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.homestays.index') }}" class="nav-link {{ request()->routeIs('admin.homestays.index')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>All Homestays</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.homestays.create') }}" class="nav-link {{ request()->routeIs('admin.homestays.create')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>Add Homestay</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Packages -->
                    <li class="nav-item {{ request()->routeIs('admin.packages.*')?'menu-open':'' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.packages.*')?'active':'' }}">
                            <i class="nav-icon fas fa-suitcase"></i>
                            <p>Packages<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.packages.index') }}" class="nav-link {{ request()->routeIs('admin.packages.index')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>All Packages</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.packages.create') }}" class="nav-link {{ request()->routeIs('admin.packages.create')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>Add Package</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Bookings -->
                    <li class="nav-item {{ request()->routeIs('admin.bookings.*')?'menu-open':'' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.bookings.*')?'active':'' }}">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Bookings<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.index')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>All Bookings</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Blog -->
                    <li class="nav-item {{ request()->routeIs('admin.blog.*')?'menu-open':'' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.blog.*')?'active':'' }}">
                            <i class="nav-icon fas fa-blog"></i>
                            <p>Blog<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.blog.index') }}" class="nav-link {{ request()->routeIs('admin.blog.index')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>All Posts</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.blog.create') }}" class="nav-link {{ request()->routeIs('admin.blog.create')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>Add Post</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.blog.categories.index') }}" class="nav-link {{ request()->routeIs('admin.blog.categories.*')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>Categories</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.blog.tags.index') }}" class="nav-link {{ request()->routeIs('admin.blog.tags.*')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>Tags</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    @role('admin')
                    <li class="nav-header">MANAGEMENT</li>

                    <!-- Users -->
                    <li class="nav-item {{ request()->routeIs('admin.users.*')?'menu-open':'' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.users.*')?'active':'' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Users<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.index')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>All Users</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.users.create') }}" class="nav-link {{ request()->routeIs('admin.users.create')?'active':'' }}">
                                    <i class="far fa-circle nav-icon"></i><p>Add User</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Villages -->
                    <li class="nav-item">
                        <a href="{{ route('admin.villages.index') }}" class="nav-link {{ request()->routeIs('admin.villages.*')?'active':'' }}">
                            <i class="nav-icon fas fa-building"></i>
                            <p>Villages</p>
                        </a>
                    </li>

                    <!-- Bank Accounts -->
                    <li class="nav-item">
                        <a href="{{ route('admin.bank-accounts.index') }}" class="nav-link {{ request()->routeIs('admin.bank-accounts.*')?'active':'' }}">
                            <i class="nav-icon fas fa-university"></i>
                            <p>Bank Accounts</p>
                        </a>
                    </li>

                    <!-- Reviews -->
                    <li class="nav-item">
                        <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*')?'active':'' }}">
                            <i class="nav-icon fas fa-star"></i>
                            <p>Reviews</p>
                        </a>
                    </li>

                    <li class="nav-header">SETTINGS & DATA</li>

                    <!-- Settings -->
                    <li class="nav-item">
                        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*')?'active':'' }}">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>Site Settings</p>
                        </a>
                    </li>

                    <!-- Reports -->
                    <li class="nav-item">
                        <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports')?'active':'' }}">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Reports</p>
                        </a>
                    </li>

                    <!-- Our Team -->
                    <li class="nav-item">
                        <a href="{{ route('admin.our-team.index') }}" class="nav-link {{ request()->routeIs('admin.our-team.*')?'active':'' }}">
                            <i class="nav-icon fas fa-user-tie"></i>
                            <p>Our Team</p>
                        </a>
                    </li>

                    <!-- Founding -->
                    <li class="nav-item">
                        <a href="{{ route('admin.founding.index') }}" class="nav-link {{ request()->routeIs('admin.founding.*')?'active':'' }}">
                            <i class="nav-icon fas fa-seedling"></i>
                            <p>The Founding</p>
                        </a>
                    </li>

                    <!-- Board Expert -->
                    <li class="nav-item">
                        <a href="{{ route('admin.board-expert.index') }}" class="nav-link {{ request()->routeIs('admin.board-expert.*')?'active':'' }}">
                            <i class="nav-icon fas fa-user-graduate"></i>
                            <p>Board Expert</p>
                        </a>
                    </li>

                    <!-- Portfolio -->
                    <li class="nav-item">
                        <a href="{{ route('admin.portfolio.index') }}" class="nav-link {{ request()->routeIs('admin.portfolio.*')?'active':'' }}">
                            <i class="nav-icon fas fa-briefcase"></i>
                            <p>Portfolio</p>
                        </a>
                    </li>
                    @endrole

                    @role('villager')
                    <li class="nav-header">VILLAGE DATA</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.bookings.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>My Bookings</p>
                        </a>
                    </li>
                    @endrole
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('title', 'Dashboard')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="icon fas fa-check"></i> {{ session('success') }}
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <strong>&copy; {{ date('Y') }} <a href="{{ route('home') }}">GODEVI</a>.</strong> All rights reserved.
    </footer>
</div>

<!-- REQUIRED SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.9.2/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

<!-- Toastr -->
<script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<!-- Summernote -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.js"></script>

<script>
    $.ajaxSetup({headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')}});
    toastr.options={progressBar:true,positionClass:'toastr-top-right',timeOut:3000};

    $(document).on('click','.btn-delete',function(){
        var id=$(this).data('id');
        var url=$(this).data('url');
        Swal.fire({
            title:'Are you sure?',
            text:"This action cannot be undone!",
            icon:'warning',
            showCancelButton:true,
            confirmButtonColor:'#d33',
            cancelButtonColor:'#6c757d',
            confirmButtonText:'Yes, delete!'
        }).then(function(result){
            if(result.isConfirmed){
                $.ajax({url:url,type:'DELETE',success:function(){
                    toastr.success('Deleted successfully');
                    if($.fn.DataTable.isDataTable('.table')){
                        location.reload();
                    }
                }});
            }
        });
    });

    // Summernote WYSIWYG
    $(function(){
        $('.summernote').summernote({
            height:300,
            toolbar:[
                ['style',['style']],
                ['font',['bold','italic','underline','clear']],
                ['color',['color']],
                ['para',['ul','ol','paragraph']],
                ['table',['table']],
                ['insert',['link','picture','video']],
                ['view',['fullscreen','codeview','help']]
            ],
            callbacks:{
                onImageUpload:function(files){
                    var data = new FormData();
                    data.append('image',files[0]);
                    $.ajax({
                        url:'{{ route("admin.upload-image") }}',
                        method:'POST',
                        data:data,
                        processData:false,
                        contentType:false,
                        success:function(url){
                            $('.summernote').summernote('insertImage',url);
                        }
                    });
                }
            }
        });

        // Image preview on file select
        $('.img-upload').on('change', function(){
            var preview = $(this).siblings('.img-preview');
            var file = this.files[0];
            if(file){
                var reader = new FileReader();
                reader.onload = function(e){
                    preview.attr('src', e.target.result).show();
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@stack('scripts')
</body>
</html>
