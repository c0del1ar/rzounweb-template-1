@extends('admin.master')

@section('title', 'File Manager')
@section('description', 'File Manager')

@section('addon_style')
<!-- jQuery and jQuery UI (REQUIRED) -->
<link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.4/themes/smoothness/jquery-ui.css" />
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.4/jquery-ui.min.js"></script>

<!-- elFinder CSS (REQUIRED) -->
<link rel="stylesheet" type="text/css" href="{{ asset($dir.'/css/elfinder.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset($dir.'/css/theme.css') }}">

<!-- elFinder JS (REQUIRED) -->
<script src="{{ asset($dir.'/js/elfinder.min.js') }}"></script>

@if($locale)
    <!-- elFinder translation (OPTIONAL) -->
    <script src="{{ asset($dir."/js/i18n/elfinder.$locale.js") }}"></script>
@endif

<!-- elFinder initialization (REQUIRED) -->
<script type="text/javascript">
    var FileBrowserDialogue = {
        init: function() {
            file_picker_callback : elFinderBrowser
        },
        mySubmit: function (file) {
            window.parent.postMessage({
                mceAction: 'fileSelected',
                data: {
                    file: file
                }
            }, '*');
        }
    };

    function elFinderBrowser (callback, value, meta) {
tinymce.activeEditor.windowManager.openUrl({
    title: 'File Manager',
    url: '{{ route("elfinder.tinymce5") }}',
    /**
     * On message will be triggered by the child window
     * 
     * @param dialogApi
     * @param details
     * @see https://www.tiny.cloud/docs/ui-components/urldialog/#configurationoptions
     */
    onMessage: function (dialogApi, details) {
        if (details.mceAction === 'fileSelected') {
            const file = details.data.file;
            
            // Make file info
            const info = file.name;
            
            // Provide file and text for the link dialog
            if (meta.filetype === 'file') {
                callback(file.url, {text: info, title: info});
            }
            
            // Provide image and alt text for the image dialog
            if (meta.filetype === 'image') {
                callback(file.url, {alt: info});
            }
            
            // Provide alternative source and posted for the media dialog
            if (meta.filetype === 'media') {
                callback(file.url);
            }
            
            dialogApi.close();
        }
    }
});
}

    $().ready(function() {
        var elf = $('#elfinder').elfinder({
            // set your elFinder options here
            @if($locale)
                lang: '{{ $locale }}', // locale
            @endif
            customData: {
                _token: '{{ csrf_token() }}'
            },
            url: '{{ route("admin.file-manager.connector") }}',  // connector URL
            soundPath: '{{ asset($dir.'/sounds') }}',
            getFileCallback: function(file) { // editor callback
                FileBrowserDialogue.mySubmit(file); // pass selected file path to TinyMCE
            }
        }).elfinder('instance');
    });
</script>
@endsection


@section('content')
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
@endsection
