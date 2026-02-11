@extends('layouts.admin', ['title' => __('Dashboard')])
@section('css')
    <link rel="stylesheet" type="text/css" href="/admin_main/css/date-picker.css">
    <link rel="stylesheet" type="text/css" href="/admin_main/css/select2.css">
    <link rel="stylesheet" type="text/css" href="/admin_main/css/chartist.css">
@endsection
@section('breadcrumb')
    <h3>Default</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item">Dashboard</li>
    </ol>
@endsection
@section('content')
    <div class="col-sm-12 col-xl-12">
        <div class="card">
            <div class="card-body">
                <form class="theme-form">
                    <div class="form-row">
                        <div class="col-xl-3">
                            <div class="input-group">
                                <input class="datepicker-here form-control digits" type="text" value="{{request('start_date')}}" placeholder="Start date" name="start_date" data-language="en" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="input-group">
                                <input class="datepicker-here form-control digits" type="text" value="{{request('end_date')}}" placeholder="End date" name="end_date" data-language="en" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="input-group">
                                <select class="form-control js-example-basic-single" name="category_id">
                                    <option disabled selected>{{__('Select category')}}</option>
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}" @if($category->id == request('category_id')) selected @endif>
                                            {{$category->name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="input-group">
                                <button class="btn btn-block btn-primary">
                                    <i class="fa fa-search"></i> Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 col-lg-6">
        <div class="card o-hidden">
            <div class="bg-app-first-color b-r-4 card-body">
                <div class="media static-top-widget">
                    <div class="align-self-center text-center"><i data-feather="navigation"></i></div>
                    <div class="media-body"><span class="m-0">Clients</span>
                        <h4 class="mb-0 counter">{{$clients_count}}</h4><i class="icon-bg" data-feather="navigation"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 col-lg-6">
        <div class="card o-hidden">
            <div class="bg-app-second-color b-r-4 card-body">
                <div class="media static-top-widget">
                    <div class="align-self-center text-center"><i data-feather="box"></i></div>
                    <div class="media-body"><span class="m-0">Advertisement</span>
                        <h4 class="mb-0 counter">{{$advertisements_count}}</h4><i class="icon-bg" data-feather="box"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 col-lg-6">
        <div class="card o-hidden">
            <div class="bg-app-first-color b-r-4 card-body">
                <div class="media static-top-widget">
                    <div class="align-self-center text-center"><i data-feather="message-square"></i></div>
                    <div class="media-body"><span class="m-0">Average ads</span>
                        <h4 class="mb-0 counter">{{$advertisements_avg}}</h4><i class="icon-bg" data-feather="message-square"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 col-lg-6">
        <div class="card o-hidden">
            <div class="bg-app-second-color b-r-4 card-body">
                <div class="media static-top-widget">
                    <div class="align-self-center text-center"><i data-feather="dollar-sign"></i></div>
                    <div class="media-body"><span class="m-0">Profit</span>
                        <h4 class="mb-0 counter">{{$advertisements_profit}}</h4><i class="icon-bg" data-feather="dollar-sign"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-xl-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h5>Advertisements count</h5>
                    </div>
                    <div class="col-sm-6">
                        <div class="pull-right d-flex buttons-right">
                            <div class="right-header">
                                <select class="form-control" id="selectAdsByValue">
                                    <option value="week">Week</option>
                                    <option value="month">Month</option>
                                    <option value="year">Year</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body chart-block admission-chart">
                <canvas id="adsLineCharts"></canvas>
            </div>
        </div>
    </div>

    <div class="col-sm-12 col-xl-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h5>Users count</h5>
                    </div>
                    <div class="col-sm-6">
                        <div class="pull-right d-flex buttons-right">
                            <div class="right-header">
                                <select class="form-control" id="selectUserByValue">
                                    <option value="week">Week</option>
                                    <option value="month">Month</option>
                                    <option value="year">Year</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body chart-block admission-chart">
                <canvas id="usersLineCharts"></canvas>
            </div>
        </div>
    </div>

{{--    <div class="col-sm-12 col-xl-12">--}}
{{--        <div class="card">--}}
{{--            <div class="card-header">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-sm-6">--}}
{{--                        <h5>Advertisement</h5>--}}
{{--                    </div>--}}
{{--                    <div class="col-sm-6">--}}
{{--                        <div class="pull-right d-flex buttons-right">--}}
{{--                            <div class="right-header">--}}
{{--                                <select class="form-control" id="selectByValue">--}}
{{--                                    <option value="today">Weak</option>--}}
{{--                                    <option value="month">Month</option>--}}
{{--                                    <option value="year">Year</option>--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="card-body chart-block" style="padding: 0">--}}
{{--                <div class="chart-overflow" id="area-chart1"></div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

@endsection
@section('script')
<script src="/admin_main/js/datepicker/date-picker/datepicker.js"></script>
<script src="/admin_main/js/datepicker/date-picker/datepicker.en.js"></script>
<script src="/admin_main/js/select2/select2.full.min.js"></script>
<script src="/admin_main/js/select2/select2-custom.js"></script>
<script src="/admin_main/js/chart/chartist/chartist.js"></script>
<script src="/admin_main/js/chart/chartjs/chart.min.js"></script>
<script>
    $("#selectAdsByValue").change(function(){
        if (this.value === 'week') {
            lineChart({!! $titleAdvertisementCountByWeek !!}, {!! $countAdvertisementCountByWeek !!},
                "adsLineCharts")
        }

        if (this.value === 'month') {
            lineChart({!! $titleAdvertisementCountByMonth !!}, {!! $countAdvertisementCountByMonth !!},
                "adsLineCharts")
        }

        if (this.value === 'year') {
            lineChart({!! $titleAdvertisementCountByYear !!}, {!! $countAdvertisementCountByYear !!},
                "adsLineCharts")
        }
    });

    $("#selectUserByValue").change(function(){
        if (this.value === 'week') {
            lineChart({!! $titleUserCountByWeek !!}, {!! $countUserCountByWeek !!},
                "usersLineCharts")
        }

        if (this.value === 'month') {
            lineChart({!! $titleUserCountByMonth !!}, {!! $countUserCountByMonth !!},
                "usersLineCharts")
        }

        if (this.value === 'year') {
            lineChart({!! $titleUserCountByYear !!}, {!! $countUserCountByYear !!},
                "usersLineCharts")
        }
    })

    $(document).ready(function() {
        lineChart({!! $titleAdvertisementCountByWeek !!}, {!! $countAdvertisementCountByWeek !!},
            "adsLineCharts")

        lineChart({!! $titleUserCountByWeek !!}, {!! $countUserCountByWeek !!},
            "usersLineCharts")
    });

    var primary = localStorage.getItem("primary") || 'rgba(74, 75, 243, 1)';

    function lineChart(labelsValue, dataValues, idValue) {

        var myLineChart = {
            labels: labelsValue,
            datasets: [{
                fillColor: "rgba(68, 102, 242,0.1)",
                strokeColor: primary,
                pointColor: primary,
                data: dataValues,
            }],
        }
        var ctx = document.getElementById(idValue).getContext("2d");

        var LineChartDemo = new Chart(ctx).Line(myLineChart, {
            pointDotRadius: 2,
            pointDotStrokeWidth: 5,
            pointDotStrokeColor: "#ffffff",
            bezierCurve: false,
            scaleShowVerticalLines: false,
            scaleGridLineColor: "#eeeeee"
        });
    }
</script>
@endsection
