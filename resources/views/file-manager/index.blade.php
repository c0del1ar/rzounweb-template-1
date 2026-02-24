@extends('admin.master')

@section('title', 'File Manager')
@section('description', 'File Manager for Admin')

@section('content')
    
    <!-- ===== Main Content Start ===== -->
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <div class="grid gap-4 md:gap-6">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header bg-white border-b border-gray-200">
                                    <h5 class="card-title text-gray-800">File Manager</h5>
                                </div>
                                <div class="card-body p-0">
                                    <div id="elfinder" class="rounded-lg overflow-hidden"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/elfinder/2.1.61/js/elfinder.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#elfinder').elfinder({
                url: '{{ route('admin.file-manager.connector') }}',
                lang: 'en',
                height: '600px',
                ui: ['toolbar', 'tree', 'path', 'stat'],
                uiOptions: {
                    toolbar: [
                        ['back', 'forward'],
                        ['reload'],
                        ['home', 'up'],
                        ['mkdir', 'mkfile', 'upload'],
                        ['open', 'download', 'getfile'],
                        ['info'],
                        ['quicklook'],
                        ['copy', 'cut', 'paste'],
                        ['rm'],
                        ['duplicate', 'rename', 'edit', 'resize', 'rotate'],
                        ['extract', 'archive'],
                        ['search'],
                        ['view', 'sort']
                    ]
                }
            });
        });
    </script>
@endsection

@section('addon_style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/elfinder/2.1.61/css/elfinder.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/elfinder/2.1.61/css/theme.min.css">
@endsection
