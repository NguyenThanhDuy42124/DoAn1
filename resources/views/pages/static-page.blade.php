@extends('layouts.app')

@section('title', $title ?? 'Thông tin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-10 col-xl-8 mx-auto">
            <article class="surface-card p-4 p-md-5">
                <h1 class="h2 mb-4 pb-3 border-bottom">{{ $title ?? 'Thông tin' }}</h1>
                <div class="static-content text-secondary">
                    {!! $content ?? 'Nội dung đang được cập nhật.' !!}
                </div>
            </article>
        </div>
    </div>
</div>
@endsection
