@extends('layouts.modern')

@section('title', 'TEST Messages - EcoManage')

@section('content')
<div style="background: white; color: black; padding: 20px; margin: 20px;">
    <h1>TEST - Messages</h1>
    <p>Si vous voyez cette page, le layout fonctionne.</p>
    <p>Received Messages: {{ isset($receivedMessages) ? $receivedMessages->count() : 'Variable non définie' }}</p>
    <p>Sent Messages: {{ isset($sentMessages) ? $sentMessages->count() : 'Variable non définie' }}</p>
</div>
@endsection
