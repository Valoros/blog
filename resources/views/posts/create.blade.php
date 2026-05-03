@extends('layouts.app')

@section('title', 'Создать пост')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-5">

                    <div class="mb-4 text-center">
                        <h1 class="fw-bold">Создать пост</h1>
                        <p class="text-muted mb-0">
                            Заполните форму ниже для публикации новой записи
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('storePost') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">
                                Заголовок
                            </label>

                            <input
                                type="text"
                                name="title"
                                id="title"
                                class="form-control form-control-lg rounded-3 @error('title') is-invalid @enderror"
                                placeholder="Введите заголовок"
                                value="{{ old('title') }}"
                            >

                            @error('title')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="body" class="form-label fw-semibold">
                                Текст поста
                            </label>

                            <textarea
                                name="body"
                                id="body"
                                rows="8"
                                class="form-control rounded-3 @error('body') is-invalid @enderror"
                                placeholder="Введите текст поста..."
                            >{{ old('body') }}</textarea>

                            @error('body')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary px-4 rounded-3">
                                Опубликовать
                            </button>

                            <a href="{{ route('index') }}" class="btn btn-outline-secondary px-4 rounded-3">
                                Назад
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection