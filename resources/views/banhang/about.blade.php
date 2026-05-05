@extends('banhang.layout.master')
@section('content')
    <div class="inner-header">
        <div class="container">
            <div class="pull-left">
                <h6 class="inner-title">Giới thiệu</h6>
            </div>
            <div class="pull-right">
                <div class="beta-breadcrumb font-large">
                    <a href="{{ route('banhang.index') }}">Trang chủ</a> / <span>Giới thiệu</span>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="container">
        <div id="content">
            <div class="our-history">
                <h2 class="text-center wow fadeInDown">Lịch sử hình thành</h2>
                <div class="space35">&nbsp;</div>

                <div class="history-slider">
                    <div class="history-navigation">
                        <a data-slide-index="0" href="#" class="circle"><span class="auto-center">2003</span></a>
                        <a data-slide-index="1" href="#" class="circle"><span class="auto-center">2004</span></a>
                        <a data-slide-index="2" href="#" class="circle"><span class="auto-center">2005</span></a>
                        <a data-slide-index="3" href="#" class="circle"><span class="auto-center">2007</span></a>
                        <a data-slide-index="4" href="#" class="circle"><span class="auto-center">2009</span></a>
                        <a data-slide-index="5" href="#" class="circle"><span class="auto-center">2011</span></a>
                        <a data-slide-index="6" href="#" class="circle"><span class="auto-center">2014</span></a>
                    </div>

                    <div class="history-slides">
                        <div>
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="/source/assets/dest/images/history.jpg" alt="">
                                </div>
                                <div class="col-sm-7">
                                    <h5 class="other-title">Khởi nguồn.</h5>
                                    <p>
                                        99 Tô Hiến Tành, Phước Mỹ, Sơn Trà <br />
                                        Đà Nẵng<br />
                                        Việt Nam
                                    </p>
                                    <div class="space20">&nbsp;</div>
                                    <p>Amian Tea & Snacks được thành lập với niềm đam mê mang đến những hương vị trà sữa
                                        tinh tế và đồ ăn vặt hấp dẫn nhất. Chúng tôi bắt đầu từ một cửa hàng nhỏ với mục
                                        tiêu mang đến trải nghiệm tuyệt vời cho mọi khách hàng.</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="/source/assets/dest/images/history.jpg" alt="">
                                </div>
                                <div class="col-sm-7">
                                    <h5 class="other-title">Mở rộng chi nhánh</h5>
                                    <p>
                                        Quận 3, TP. Hồ Chí Minh<br />
                                        Việt Nam
                                    </p>
                                    <div class="space20">&nbsp;</div>
                                    <p>Với sự ủng hộ của quý khách hàng, chúng tôi đã mở rộng quy mô, nâng cấp không gian
                                        hiện đại để phục vụ nhiều bạn trẻ hơn nhưng vẫn giữ trọn công thức pha chế độc
                                        quyền.</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="/source/assets/dest/images/history.jpg" alt="">
                                </div>
                                <div class="col-sm-7">
                                    <h5 class="other-title">Phát triển đa dạng sản phẩm</h5>
                                    <p>
                                        Hà Nội / Đà Nẵng
                                    </p>
                                    <div class="space20">&nbsp;</div>
                                    <p>Chúng tôi không ngừng sáng tạo thêm các dòng đồ uống mới như trà sữa kem cheese, trà
                                        trái cây tươi, và các mẹt đồ ăn vặt phong phú.</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="/source/assets/dest/images/history.jpg" alt="">
                                </div>
                                <div class="col-sm-7">
                                    <h5 class="other-title">Chứng nhận chất lượng</h5>
                                    <p>
                                        Giải thưởng Bánh Ngọt Xuất Sắc 2007
                                    </p>
                                    <div class="space20">&nbsp;</div>
                                    <p>Tự hào nhận được các chứng nhận vệ sinh an toàn thực phẩm và giải thưởng uy tín trong
                                        ngành ẩm thực.</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="/source/assets/dest/images/history.jpg" alt="">
                                </div>
                                <div class="col-sm-7">
                                    <h5 class="other-title">Hợp tác quốc tế</h5>
                                    <p>
                                        Kết nối hương vị thế giới
                                    </p>
                                    <div class="space20">&nbsp;</div>
                                    <p>Hợp tác với các chuyên gia pha chế hàng đầu để mang những công thức đồ uống độc đáo
                                        từ Đài Loan, Thái Lan về phục vụ thực khách Việt.</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="/source/assets/dest/images/history.jpg" alt="">
                                </div>
                                <div class="col-sm-7">
                                    <h5 class="other-title">Phát triển hệ thống Online</h5>
                                    <p>
                                        Website & App đặt hàng
                                    </p>
                                    <div class="space20">&nbsp;</div>
                                    <p>Ra mắt hệ thống đặt hàng trực tuyến tiện lợi, giao hàng nhanh chóng trong nội thành.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="row">
                                <div class="col-sm-5">
                                    <img src="/source/assets/dest/images/history.jpg" alt="">
                                </div>
                                <div class="col-sm-7">
                                    <h5 class="other-title">Khai trương showroom mới</h5>
                                    <p>
                                        Không gian sang trọng tại Quận 1
                                    </p>
                                    <div class="space20">&nbsp;</div>
                                    <p>Hoàn thiện không gian trải nghiệm sang trọng, là điểm đến lý tưởng cho những tín đồ
                                        yêu trà sữa và những buổi tụ tập bạn bè.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space50">&nbsp;</div>
            <hr />
            <div class="space50">&nbsp;</div>
            <h2 class="text-center wow fadeInDown">Niềm đam mê truyền tải qua từng sản phẩm</h2>
            <div class="space20">&nbsp;</div>
            <p class="text-center wow fadeInLeft">Chúng tôi coi trọng từng chi tiết nhỏ nhất trong quá trình pha chế.<br />
                Mỗi ly trà sữa là một lời cảm ơn chân thành dành tặng khách hàng. </p>
            <div class="space35">&nbsp;</div>

            <div class="row">
                <div class="col-sm-2 col-sm-push-2">
                    <div class="beta-counter">
                        <p class="beta-counter-icon"><i class="fa fa-user"></i></p>
                        <p class="beta-counter-value timer numbers" data-to="19855" data-speed="2000">19855</p>
                        <p class="beta-counter-title">Khách hàng hài lòng</p>
                    </div>
                </div>

                <div class="col-sm-2 col-sm-push-2">
                    <div class="beta-counter">
                        <p class="beta-counter-icon"><i class="fa fa-coffee"></i></p>
                        <p class="beta-counter-value timer numbers" data-to="3568" data-speed="2000">3568</p>
                        <p class="beta-counter-title">Công thức độc quyền</p>
                    </div>
                </div>

                <div class="col-sm-2 col-sm-push-2">
                    <div class="beta-counter">
                        <p class="beta-counter-icon"><i class="fa fa-clock-o"></i></p>
                        <p class="beta-counter-value timer numbers" data-to="258934" data-speed="2000">258934</p>
                        <p class="beta-counter-title">Giờ phục vụ tận tâm</p>
                    </div>
                </div>

                <div class="col-sm-2 col-sm-push-2">
                    <div class="beta-counter">
                        <p class="beta-counter-icon"><i class="fa fa-map-marker"></i></p>
                        <p class="beta-counter-value timer numbers" data-to="150" data-speed="2000">150</p>
                        <p class="beta-counter-title">Điểm phân phối</p>
                    </div>
                </div>
            </div> <!-- .beta-counter block end -->

            <div class="space50">&nbsp;</div>
            <hr />
            <div class="space50">&nbsp;</div>

            <h2 class="text-center wow fadeInDown">Đội ngũ tuyệt vời</h2>
            <div class="space20">&nbsp;</div>
            <h5 class="text-center other-title wow fadeInLeft">Người sáng lập</h5>
            <p class="text-center wow fadeInRight">Tâm huyết của những người yêu đồ uống đã gắn kết chúng tôi lại với nhau.
            </p>
            <div class="space20">&nbsp;</div>
            <div class="row">
                <div class="col-sm-6 wow fadeInLeft">
                    <div class="beta-person media">
                        <img class="pull-left" src="/source/assets/dest/images/person2.jpg" alt="">
                        <div class="media-body beta-person-body">
                            <h5>Nguyễn Văn Anh</h5>
                            <p class="font-large">Người sáng lập</p>
                            <p>Hơn 20 năm kinh nghiệm trong ngành đồ uống, luôn nỗ lực mang đến những hương vị mới mẻ và
                                chất lượng nhất.</p>
                            <a href="#">Xem dự án <i class="fa fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 wow fadeInRight">
                    <div class="beta-person media ">
                        <img class="pull-left" src="/source/assets/dest/images/person3.jpg" alt="">
                        <div class="media-body beta-person-body">
                            <h5>Trần Thị Bình</h5>
                            <p class="font-large">Giám đốc sản xuất</p>
                            <p>Đảm bảo quy trình sản xuất nghiêm ngặt, lựa chọn nguyên liệu tươi sạch nhất cho mỗi sản phẩm.
                            </p>
                            <a href="#">Xem dự án <i class="fa fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space60">&nbsp;</div>
            <h5 class="text-center other-title wow fadeInDown">Những cộng sự tâm huyết</h5>
            <p class="text-center wow fadeInUp">Sự chuyên nghiệp và niềm vui trong công việc tạo nên những kỳ tích.</p>
            <div class="space20">&nbsp;</div>
            <div class="row">
                <div class="col-sm-3">
                    <div class="beta-person beta-person-full">
                        <div class="bets-img-hover">
                            <img src="/source/assets/dest/images/person1.jpg" alt="">
                        </div>
                        <div class="beta-person-body">
                            <h5>Lê Văn Cường</h5>
                            <p class="font-large">Đầu bếp chính</p>
                            <p>Chuyên gia pha chế với những công thức độc bản.</p>
                            <a href="#">Xem dự án <i class="fa fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="beta-person beta-person-full">
                        <div class="bets-img-hover">
                            <img src="/source/assets/dest/images/person2.jpg" alt="">
                        </div>
                        <div class="beta-person-body">
                            <h5>Phạm Minh Đức</h5>
                            <p class="font-large">Quản lý chất lượng</p>
                            <p>Luôn nghiêm khắc với từng sản phẩm trước khi đến tay khách hàng.</p>
                            <a href="#">Xem dự án <i class="fa fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="beta-person beta-person-full">
                        <div class="bets-img-hover">
                            <img src="/source/assets/dest/images/person3.jpg" alt="">
                        </div>
                        <div class="beta-person-body">
                            <h5>Hoàng Thu Giang</h5>
                            <p class="font-large">Chuyên viên tư vấn</p>
                            <p>Lắng nghe và hỗ trợ khách hàng tìm được món đồ uống ưng ý nhất.</p>
                            <a href="#">Xem dự án <i class="fa fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="beta-person beta-person-full">
                        <div class="bets-img-hover">
                            <img src="/source/assets/dest/images/person4.jpg" alt="">
                        </div>
                        <div class="beta-person-body">
                            <h5>Đặng Văn Hùng</h5>
                            <p class="font-large">Vận hành website</p>
                            <p>Đảm bảo trải nghiệm mua hàng online luôn thuận tiện và nhanh chóng.</p>
                            <a href="#">Xem dự án <i class="fa fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- #content -->
    </div> <!-- .container -->
@endsection