@extends('layouts.card')

@section('content')
<div id="app">
    <input type="hidden" id="card-id" value="{{ $card->id }}">
    <card-detail></card-detail>
</div>
@endsection
