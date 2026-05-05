@extends('admin.master')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Liên hệ
                    <small>Phản hồi</small>
                </h1>
            </div>
            <!-- /.col-lg-12 -->
            <div class="col-lg-7" style="padding-bottom:120px">
                @if(count($errors) > 0)
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $err)
                            {{ $err }}<br>
                        @endforeach
                    </div>
                @endif
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <strong>Nội dung thư của khách hàng</strong>
                    </div>
                    <div class="panel-body">
                        <p><strong>Người gửi:</strong> {{ $contact->name }}</p>
                        <p><strong>Email:</strong> {{ $contact->email }}</p>
                        <p><strong>Tiêu đề:</strong> {{ $contact->subject }}</p>
                        <hr>
                        <p><strong>Lời nhắn:</strong></p>
                        <p>{{ $contact->message }}</p>
                    </div>
                </div>

                @if($contact->status == 'replied')
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <strong>Nội dung đã phản hồi</strong>
                        </div>
                        <div class="panel-body">
                            {!! nl2br(e($contact->admin_reply)) !!}
                        </div>
                    </div>
                @else
                    <form action="{{ route('admin.contactPostReply', $contact->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Soạn email phản hồi tới khách hàng:</label>
                            <textarea name="reply_message" class="form-control" rows="10" placeholder="Nhập nội dung email..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Gửi Email Phản Hồi</button>
                        <a href="{{ route('admin.contactList') }}" class="btn btn-default">Quay lại</a>
                    </form>
                @endif
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
@endsection
