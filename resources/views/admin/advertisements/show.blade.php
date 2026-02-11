@extends('layouts.admin', ['title' => __('Advertisement details')])
@section('css')
    <link rel="stylesheet" href="/assets/fonts/font-awesome/fontawesome.css" />
    <link rel="stylesheet" href="/assets/css/vendor/slick.min.css" />
    <link rel="stylesheet" href="/assets/css/custom/main.css" />
    <link rel="stylesheet" href="/assets/css/custom/ad-details.css" />
@endsection
@section('breadcrumb')
    <h3>{{__('Advertisement details')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item"><a href="{{route('admin.advertisements.index')}}">{{__('Advertisements')}}</a></li>
        <li class="breadcrumb-item active">{{__('Advertisement details')}}</li>
    </ol>
    <style>
        .card-header {
            margin-bottom: 25px;
        }
        .row {
            margin-left: 0px;
        }
    </style>
@endsection
@section('content')

    <div class="col-md-12">
        <section class="inner-section ad-details-part" style="margin-bottom: 0px;">
            <div class="container">
                <div class="row content-reverse">
                    <div class="col-lg-4">
                        <div class="common-card price">
                            <h3>{{$advertisement->price . ' '. __('Pound')}}<span>/{{$advertisement->negotiable == 1 ? __('Negotiable') : __('Not negotiable')}}</span></h3>
                            <i class="fas fa-tag"></i>
                        </div>
                        <div class="common-card">
                            <div class="card-header"><h6 class="card-title">{{__('author info')}}</h6></div>
                            <div class="ad-details-author">
                                <a href="ad-details-left.html#" class="author-img active"><img src="{{$user->image}}" alt="avatar" /></a>
                                <div class="author-meta">
                                    <h4><a href="ad-details-left.html#">{{$user->name}}</a></h4>
                                    <h6>joined: {{$user->created_at->format('F d Y')}}</h6>
                                </div>
                                <div class="author-widget">
{{--                                    <a href="profile.html" title="Profile" class="fas fa-eye"></a>--}}
                                    <a href="mailto:{{$user->email}}" title="Message" class="fas fa-envelope"></a>
                                    <button type="button" title="Number" class="fas fa-phone" data-toggle="modal" data-target="#number"></button>
                                </div>
                                <ul class="author-list">
                                    <li>
                                        <h6>total ads</h6>
                                        <p>{{$user->advertisements_count}}</p>
                                    </li>
                                    <li>
                                        <h6>total stories</h6>
                                        <p>{{$user->stories_count}}</p>
                                    </li>
                                    <li>
                                        <h6>total follower</h6>
                                        <p>{{$user->followers_count}}</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        @if($advertisement->latitude != "null")
                        <div class="common-card">
                            <div class="card-header"><h6 class="card-title">area map</h6></div>
                            <iframe src="https://maps.google.com/maps?q={{$advertisement->latitude}},{{$advertisement->longitude}}&hl=en&z=14&amp;output=embed" width="100%" height="400" frameborder="0" style="border:0" allowfullscreen></iframe>
                        </div>
                        @endif
                    </div>
                    <div class="col-lg-8">
                        <div class="common-card">
                            <h6 class="ad-details-address">
                        <span class="flat-badge sale">
                            @if($advertisement->purchased == 1)
                                Sold out
                            @else
                                For sale
                            @endif
                        </span>
                                <span style="padding: 5px">
                            {{optional($advertisement->government)->name. ' '. optional($advertisement->city)->name. ' '. optional($advertisement->area)->name}}
                        </span>
                            </h6>
                            <h3 class="ad-details-title">{{$advertisement->title}}</h3>
                            <div class="ad-details-meta">
                                <a class="view">
                                    <i class="fas fa-eye"></i><span><strong>({{$advertisement->view_count}})</strong>preview</span>
                                </a>
                                <a href="#reviews" class="rating">
                                    <i class="fas fa-star"></i><span><strong>({{$comments->count()}})</strong>reviews</span>
                                </a>
                            </div>
                            <div class="ad-details-slider-group">
                                <div class="ad-details-slider slider-arrow">
                                    @foreach($advertisement->images as $image)
                                        <div><img src="{{$image->image}}" alt="details" /></div>
                                    @endforeach
                                </div>
                                @if($advertisement->special == 1)
                                    <div class="cross-vertical-badge ad-details-badge">
                                        <i class="fas fa-clipboard-check"></i><span>{{__('Special')}}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="ad-thumb-slider">
                                @foreach($advertisement->images as $image)
                                    <div><img src="{{$image->image}}" alt="details" /></div>
                                @endforeach
                            </div>
                        </div>
                        <div class="common-card">
                            <div class="card-header"><h6 class="card-title">Specification</h6></div>
                            <ul class="ad-details-specific">
                                <li>
                                    <h6>{{$advertisement->used_tag_value->first()->parent->key}}:</h6>
                                    <p>{{$advertisement->used_tag_value->first()->value}}</p>
                                </li>
                                @foreach($advertisement->value as $attribute)
                                    <li>
                                        <h6>{{$attribute->parent->key}}:</h6>
                                        <p>{{$attribute->value}}</p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="common-card">
                            <div class="card-header"><h6 class="card-title">description</h6></div>
                            <p class="ad-details-desc">
                                {{$advertisement->description}}
                            </p>
                        </div>
                        <div class="common-card" id="review">
                            <div class="card-header"><h6 class="card-title">reviews ({{$comments->count()}})</h6></div>
                            <div class="ad-details-review">
                                <ul class="review-list">
                                    @foreach($comments as $comment)
                                        <li class="review-item">
                                            <div class="review-user">
                                                <div class="review-head">
                                                    <div class="review-profile">
                                                        <a href="ad-details-left.html#" class="review-avatar"><img src="{{$comment->user->image}}" alt="review" /></a>
                                                        <div class="review-meta">
                                                            <h6><a href="ad-details-left.html#">{{$comment->user->name}} -</a><span>{{$comment->created_at->format('F d Y')}}</span></h6>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="review-desc">{{$comment->content}}</p>
                                            </div>
                                        </li>
                                    @endforeach
                                    {{$comments->links()}}
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="inner-section related-part">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-center-heading">
                            <h2>Related This <span>Ads</span></h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="related-slider slider-arrow">
                            @foreach($advertisements as $advertisement)
                                <div class="product-card">
                                    <a class="product-media" target="_blank" href="{{route('admin.advertisements.show', $advertisement->id)}}">
                                        <div class="product-img">
                                            <img src="{{$advertisement->images()->first()->image}}" alt="product" />
                                        </div>
                                        <div class="product-type"><span class="flat-badge sale">sale</span></div>
                                        <ul class="product-action">
                                            <li class="view"><i class="fas fa-eye"></i><span>{{$advertisement->view_count}}</span></li>
{{--                                            <li class="click"><i class="fas fa-mouse"></i><span>134</span></li>--}}
                                            <li class="rating"><i class="fas fa-star"></i><span>{{$advertisement->comments_count}}</span></li>
                                        </ul>
                                    </a>
                                    <div class="product-content">
                                        <h6 class="product-title"><a href="ad-details-left.html#">{{$advertisement->title}}</a></h6>
                                        <div class="product-meta">
                                            <span><i class="fas fa-map-marker-alt"></i>{{optional($advertisement->city)->name. ' '. optional($advertisement->area)->name}}</span>
                                        </div>
                                        <div class="product-info">
                                            <h6 class="product-price">{{$advertisement->price . ' '. __('Pound')}}<span>/{{$advertisement->negotiable == 0 ? __('Negotiable') : __('Not negotiable')}}</span></h6>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="modal fade" id="number">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Contact this Number</h4>
                    <button class="fas fa-times" data-dismiss="modal"></button>
                </div>
                <div class="modal-body"><h3 class="modal-number">{{$user->phone}}</h3></div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="currency">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Choose a Currency</h4>
                    <button class="fas fa-times" data-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <button class="modal-link active">United States Doller (USD) - $</button><button class="modal-link">Euro (EUR) - €</button><button class="modal-link">British Pound (GBP) - £</button>
                    <button class="modal-link">Australian Dollar (AUD) - A$</button><button class="modal-link">Canadian Dollar (CAD) - C$</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="language">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Choose a Language</h4>
                    <button class="fas fa-times" data-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <button class="modal-link active">English</button><button class="modal-link">bangali</button><button class="modal-link">arabic</button><button class="modal-link">germany</button>
                    <button class="modal-link">spanish</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="/assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="/assets/js/vendor/popper.min.js"></script>
    <script src="/assets/js/vendor/slick.min.js"></script>
    <script src="/assets/js/custom/slick.js"></script>
    <script src="/assets/js/custom/main.js"></script>
@endsection
