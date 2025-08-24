@extends('layouts.modern')

@section('title', 'Legacy - messages/simple (archivé)')

@section('content')
    {{-- Archive of legacy messages/simple --}}
    @includeIf('messages.index')
@endsection
<!DOCTYPE html>
<html>
<head>
    <title>ARCHIVE: messages/simple</title>
</head>
<body>
<!-- Legacy messages/simple archived. To restore, copy this file back to resources/views/messages/simple.blade.php -->
@php echo "Legacy messages/simple archived."; @endphp
</body>
</html>
