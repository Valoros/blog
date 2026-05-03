@extends('layouts.app')

@php use Illuminate\Support\Str; @endphp

@section('title', 'Посты')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Все посты</h1>
            <p class="text-muted mb-0">Последние публикации пользователей</p>
        </div>

        <a href="{{ route('showCreate') }}" class="btn btn-primary rounded-3 px-4">
            Создать пост
        </a>
    </div>

    @if($posts->count())
        <div class="row g-4">

            @foreach($posts as $post)
                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body d-flex flex-column p-4">

                            <div class="mb-3">
                                <h4 class="fw-bold mb-2">
                                    {{ $post->title }}
                                </h4>

                                <small class="text-muted">
                                    Автор:
                                    {{ $post->user->name ?? 'Неизвестно' }}
                                </small>
                            </div>

                            <p class="text-muted flex-grow-1">
                                {{ Str::limit($post->body, 120) }}
                            </p>
                        </div>

                        <div class="card-footer bg-white border-0 px-4 pb-4 pt-0">
                            <small class="text-muted">
                                {{ $post->created_at->format('d.m.Y H:i') }}
                            </small>
                        </div>
                    </div>

                </div>
            @endforeach

        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">

                <h3 class="fw-bold mb-3">Постов пока нет</h3>
                <p class="text-muted mb-4">
                    Будьте первым, кто создаст новую публикацию.
                </p>

                <a href="{{ route('showCreate') }}" class="btn btn-primary px-4 rounded-3">
                    Создать пост
                </a>

            </div>
        </div>
    @endif

</div>
@endsection