@extends('banhang.layout.master')
@section('content')
    <div class="inner-header">
        <div class="container">
            <div class="pull-left">
                <h6 class="inner-title">Liên hệ</h6>
            </div>
            <div class="pull-right">
                <div class="beta-breadcrumb font-large">
                    <a href="{{ route('banhang.index') }}">Trang chủ</a> / <span>Liên hệ</span>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="beta-map">
        <div class="abs-fullwidth beta-map wow flipInX">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3833.895315801737!2d108.2412988!3d16.059949!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3142177f2ced6d8b%3A0xe282c779264f7088!2zVHLGsOG7nW5nIENhbyDEkOG6s25nIMSQw6AgTuG6tW5nIChUcuG7pSBz4bufIGNo763fbmguK!5e0!3m2!1svi!2s!4v1713963700000!5m2!1svi!2s"
                width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
    <div class="container">
        <div id="content" class="space-top-none">
            <div class="space50">&nbsp;</div>
            <div class="row">
                <div class="col-sm-8">
                    <h2>Biểu mẫu liên hệ</h2>
                    <div class="space20">&nbsp;</div>
                    <p>Chúng tôi luôn sẵn lòng lắng nghe ý kiến đóng góp và phản hồi từ quý khách. Nếu bạn có bất kỳ câu hỏi
                        hoặc yêu cầu nào, vui lòng điền vào biểu mẫu dưới đây, chúng tôi sẽ phản hồi sớm nhất có thể.</p>
                    <div class="space20">&nbsp;</div>
                    @if(Session::has('success'))
                        <div class="alert alert-success">{{ Session::get('success') }}</div>
                    @endif
                    <form action="{{ route('banhang.postlienhe') }}" method="post" class="contact-form">
                        @csrf
                        <div class="form-block">
                            <input name="your_name" type="text" placeholder="Họ tên của bạn (bắt buộc)" required>
                            @error('your_name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-block">
                            <input name="your_email" type="email" placeholder="Email của bạn (bắt buộc)" required>
                            @error('your_email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-block">
                            <input name="your_subject" type="text" placeholder="Tiêu đề">
                        </div>
                        <div class="form-block">
                            <textarea name="your_message" placeholder="Lời nhắn của bạn" required></textarea>
                            @error('your_message') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-block">
                            <button type="submit" class="beta-btn primary">Gửi tin nhắn <i
                                    class="fa fa-chevron-right"></i></button>
                        </div>
                    </form>
                </div>
                <div class="col-sm-4">
                    <h2>Thông tin liên hệ</h2>
                    <div class="space20">&nbsp;</div>

                    <h6 class="contact-title">Địa chỉ</h6>
                    <p>
                        90-92 Lê Thị Riêng, Bến Thành, Quận 1<br>
                        Thành phố Hồ Chí Minh <br>
                        Việt Nam
                    </p>
                    <div class="space20">&nbsp;</div>
                    <h6 class="contact-title">Hợp tác kinh doanh</h6>
                    <p>
                        Mọi yêu cầu hợp tác và đại lý xin gửi về: <br>
                        <a href="mailto:contact@bakersalley.com">contact@bakersalley.com</a>
                    </p>
                    <div class="space20">&nbsp;</div>
                    <h6 class="contact-title">Tuyển dụng</h6>
                    <p>
                        Chúng tôi luôn tìm kiếm những tài năng gia nhập đội ngũ. <br>
                        <a href="mailto:hr@bakersalley.com">hr@bakersalley.com</a>
                    </p>
                </div>
            </div>
        </div> <!-- #content -->
    </div> <!-- .container -->
@endsection