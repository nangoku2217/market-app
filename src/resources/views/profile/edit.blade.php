@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="register-form__content">
    <h1 class="register-form__heading">プロフィール設定</h1>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="form">
        @csrf
        @method('PATCH')

        <div class="form__group" style="text-align: center;">
            <div class="profile-image-flex">
            <div class="profile-image-preview">
                @if ($user->profile_image)
                    <img src="{{ asset('storage/' . $user->profile_image) }}" alt="プロフィール画像" style="width:120px; height:120px; object-fit:cover; border-radius:50%; background:#ddd;">
                @else
                    <div style="width:120px; height:120px; border-radius:50%; background:#ddd; margin:0 auto;"></div>
                @endif
            </div>
            
            <label for="profile_image" class="image-select-btn">画像を選択する</label>
            <input type="file" name="profile_image" id="profile_image" accept="image/*" style="display:none;">
            </div>
        </div>

        <div class="form__group">
            <div class="form__group-title"><span class="form__label--item">ユーザー名</span></div>
            <div class="form__input--text">
                <input type="text" name="username" value="{{ old('username', $user->username) }}">
            </div>
        </div>

        <div class="form__group">
            <div class="form__group-title"><span class="form__label--item">郵便番号</span></div>
            <div class="form__input--text">
                <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}">
            </div>
        </div>

        <div class="form__group">
            <div class="form__group-title"><span class="form__label--item">住所</span></div>
            <div class="form__input--text">
                <input type="text" name="address" value="{{ old('address', $user->address) }}">
            </div>
        </div>

        <div class="form__group">
            <div class="form__group-title"><span class="form__label--item">建物名</span></div>
            <div class="form__input--text">
                <input type="text" name="building" value="{{ old('building', $user->building) }}">
            </div>
        </div>


        <div class="form__error">
            @foreach ($errors->all() as $error)
                <p class="form__error-message">{{ $error }}</p>
            @endforeach
        </div>

        <div class="form__button">
            <button type="submit" class="form__button-submit">更新する</button>
        </div>
    </form>
</div>
@endsection