@extends('banhang.layout.master')
@section('content')
	<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Sản phẩm</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb font-large">
					<a href="{{ route('banhang.index') }}">Trang chủ</a> / <span>Chi tiết sản phẩm</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>

	<div class="container">
		<div id="content">
			<div class="row">
				<div class="col-sm-9">

					<div class="row">
						<div class="col-sm-4">
							<img src="/source/image/product/{{$sanpham->image}}" alt="" height="250px">
						</div>
						<div class="col-sm-8">
							<div class="single-item-body">
								<p class="single-item-title">{{$sanpham->name}}</p>
								<p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                    @if($sanpham->promotion_price==0)
                                        <span class="flash-sale">{{ number_format($sanpham->unit_price) }} đồng</span>
                                    @else
                                        <span class="flash-del">{{ number_format($sanpham->unit_price) }} đồng</span>
                                        <span class="flash-sale">{{ number_format($sanpham->promotion_price) }} đồng</span>
                                    @endif
								</p>
							</div>

							<div class="clearfix"></div>
							<div class="space20">&nbsp;</div>

							<div class="single-item-desc">
								<p>{{$sanpham->description}}</p>
							</div>
							<div class="space20">&nbsp;</div>

							<p>Tùy chọn:</p>
							<div class="single-item-options">
								<select class="wc-select" name="size">
									<option>Kích cỡ</option>
									<option value="S">S (Nhỏ)</option>
									<option value="M">M (Vừa)</option>
									<option value="L">L (Lớn)</option>
								</select>
								<select class="wc-select" name="color">
									<option>Hương vị</option>
									<option value="Original">Truyền thống</option>
									<option value="Extra">Đặc biệt</option>
								</select>
								<select class="wc-select" name="qty">
									<option>SL</option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
								</select>
								<a class="add-to-cart" href="{{ route('banhang.addtocart',$sanpham->id) }}" title="Thêm vào giỏ hàng"><i class="fa fa-shopping-cart"></i></a>
                                <a class="beta-btn primary" href="{{ route('banhang.addtocart',$sanpham->id) }}" style="padding: 10px 20px;">Mua ngay <i class="fa fa-chevron-right"></i></a>
								<div class="clearfix"></div>
							</div>
						</div>
					</div>

					<div class="space40">&nbsp;</div>
					<div class="woocommerce-tabs">
						<ul class="tabs">
							<li><a href="#tab-description">Mô tả sản phẩm</a></li>
							<li><a href="#tab-reviews">Đánh giá (0)</a></li>
						</ul>

						<div class="panel" id="tab-description">
							@if($sanpham->description)
                                <p>{!! $sanpham->description !!}</p>
                            @else
                                <p>Sản phẩm <strong>{{$sanpham->name}}</strong> hiện đang là một trong những món "best-seller" tại Amian Tea & Snacks. Với nguyên liệu tươi ngon được tuyển chọn kỹ lưỡng, chúng tôi cam kết mang đến hương vị tuyệt vời nhất cho khách hàng.</p>
                                <p>Hãy thử ngay để cảm nhận sự khác biệt!</p>
                            @endif
                            <div class="space20">&nbsp;</div>
                            <div class="share-box">
                                <span style="font-weight: bold; margin-right: 10px;">Chia sẻ:</span>
                                <a href="#" style="margin-right: 10px; color: #3b5998;"><i class="fa fa-facebook-official fa-2x"></i></a>
                                <a href="#" style="margin-right: 10px; color: #1da1f2;"><i class="fa fa-twitter-square fa-2x"></i></a>
                                <a href="#" style="color: #25d366;"><i class="fa fa-whatsapp fa-2x"></i></a>
                            </div>
						</div>
						<div class="panel" id="tab-reviews">
							<p>Chưa có đánh giá nào cho sản phẩm này.</p>
						</div>
					</div>
					<div class="space50">&nbsp;</div>
					<div class="beta-products-list">
						<h4>Sản phẩm tương tự</h4>

						<div class="row">
                            @foreach($related_products as $sp)
							<div class="col-sm-4">
								<div class="single-item">
                                    @if($sp->promotion_price!=0)
                                    <div class="ribbon-wrapper"><div class="ribbon sale">Khuyến mãi</div></div>
                                    @endif
									<div class="single-item-header">
										<a href="{{ route('banhang.chitiet',$sp->id) }}"><img src="/source/image/product/{{$sp->image}}" alt="" height="250px"></a>
									</div>
									<div class="single-item-body">
										<p class="single-item-title">{{$sp->name}}</p>
										<p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                            @if($sp->promotion_price==0)
                                                <span class="flash-sale">{{ number_format($sp->unit_price) }} đồng</span>
                                            @else
                                                <span class="flash-del">{{ number_format($sp->unit_price) }} đồng</span>
                                                <span class="flash-sale">{{ number_format($sp->promotion_price) }} đồng</span>
                                            @endif
										</p>
									</div>
									<div class="single-item-caption">
										<a class="add-to-cart pull-left" href="{{ route('banhang.addtocart',$sp->id) }}"><i class="fa fa-shopping-cart"></i></a>
										<a class="beta-btn primary" href="{{ route('banhang.chitiet',$sp->id) }}">Chi tiết <i class="fa fa-chevron-right"></i></a>
										<div class="clearfix"></div>
									</div>
								</div>
							</div>
                            @endforeach
						</div>
					</div> <!-- .beta-products-list -->
				</div>
				<div class="col-sm-3 aside">
					<div class="widget">
						<h3 class="widget-title">Bán chạy nhất</h3>
						<div class="widget-body">
							<div class="beta-sales beta-lists">
                                @foreach($top_products as $sp)
								<div class="media beta-sales-item">
									<a class="pull-left" href="{{ route('banhang.chitiet',$sp->id) }}"><img src="/source/image/product/{{$sp->image}}" alt=""></a>
									<div class="media-body">
										{{$sp->name}}
										<span class="beta-sales-price">@if($sp->promotion_price==0){{ number_format($sp->unit_price) }} @else {{ number_format($sp->promotion_price) }} @endif đồng</span>
									</div>
								</div>
                                @endforeach
							</div>
						</div>
					</div> <!-- best sellers widget -->
					<div class="widget">
						<h3 class="widget-title">Sản phẩm mới</h3>
						<div class="widget-body">
							<div class="beta-sales beta-lists">
                                @foreach($new_products as $sp)
								<div class="media beta-sales-item">
									<a class="pull-left" href="{{ route('banhang.chitiet',$sp->id) }}"><img src="/source/image/product/{{$sp->image}}" alt=""></a>
									<div class="media-body">
										{{$sp->name}}
										<span class="beta-sales-price">@if($sp->promotion_price==0){{ number_format($sp->unit_price) }} @else {{ number_format($sp->promotion_price) }} @endif đồng</span>
									</div>
								</div>
                                @endforeach
							</div>
						</div>
					</div> <!-- best sellers widget -->
				</div>
			</div>
		</div> <!-- #content -->
	</div> <!-- .container -->
@endsection
