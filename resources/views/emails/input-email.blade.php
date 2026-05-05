@extends('banhang.layout.master')
@section('content')
<div class="row" style="height:300px; max-width: 500px; margin: auto;padding: 10px;">
    <div class="column">
        <div class="login-form">
            <form action='{{route("postInputEmail")}}' method='POST'>
                @csrf
                <h1>Reset mật khẩu</h1>
                @if(Session::has('message'))
                    <div class="alert alert-danger">{{ Session::get('message') }}</div>
                @endif
                <div class="input-box">
                    <input name="txtEmail" type="text" placeholder="Nhập địa chỉ email của bạn để nhận mật khẩu mới" value="{{ isset($request->txtEmail) ? $request->txtEmail : '' }}">
                    <span class="error"></span>
                </div>

                <div class="btn-box" style="margin-top: 15px;">
                    <button class="beta-btn primary" type='submit' name="btnGetPassword">Nhận mật khẩu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
